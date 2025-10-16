<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use App\Notifications\InvoiceStatusNotification;
use App\Services\StripeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    protected $stripeService;

    public function __construct(StripeService $stripeService)
    {
        $this->stripeService = $stripeService;
    }
    public function index()
    {
        $payments = Payment::with('invoice.broker')
            ->latest('payment_date')
            ->get();

        foreach ($payments as $payment) {
            if ($payment->status === 'paid') {

                $pendingAmount = 0;
            } else {
                $pendingAmount = $payment->pending_amount - $payment->pending_factoring_fee;
            }

            $statusClasses = [
                'unpaid'         => 'danger',
                'partially_paid' => 'warning',
                'paid'           => 'success',
            ];

            $status     = $payment->status;
            $badgeClass = $statusClasses[$status] ?? 'warning';

            // Add the calculated values to each payment object
            $payment->pendingAmountToPay = $pendingAmount;

            $payment->badgeClass = $badgeClass;

        }
        // dd($payments);
        return view('admin.payments.index', compact('payments'));
    }
    public function view($id)
    {
        // Get a single payment belonging to the current user
        $payment = Payment::with('invoice.broker')
            ->findOrFail($id);
        if ($payment->status === 'paid') {
            $payment->pendingAmountToPay = 0;
        } else {
            $payment->pendingAmountToPay = $payment->pending_amount - $payment->pending_factoring_fee;
        }

        $payment->badgeClass = $payment->status === 'unpaid' ? 'danger' :
        ($payment->status === 'partially_paid' ? 'warning' : 'success');

        return view('admin.payments.view', compact('payment'));
    }
    public function download($id)
    {
        try {
            // Load payment with relationships
            $payment = Payment::with(['invoice.broker'])
                ->findOrFail($id);

            $admin = auth()->user()->load('businessInformation')->firstOrFail();

            // Ensure temp directory exists
            $tempDir = storage_path('app/temp');
            if (! File::exists($tempDir)) {
                File::makeDirectory($tempDir, 0755, true);
            }

            // Generate unique filename
            $filename = "payment-invoice-{$payment->invoice->invoice_no}-" . time() . '.pdf';
            $pdfPath  = storage_path("app/temp/{$filename}");

            // Create mPDF instance
            $mpdf = new \Mpdf\Mpdf([
                'mode'          => 'utf-8',
                'format'        => 'A4',
                'orientation'   => 'P',
                'margin_left'   => 12,
                'margin_right'  => 12,
                'margin_top'    => 12,
                'margin_bottom' => 12,
                'default_font'  => 'arial',
            ]);

            // Generate the HTML content
            $html = view('client.payments.pdf', [
                'payment' => $payment,
                'invoice' => $payment->invoice, // Pass invoice separately for clarity
                'admin'   => $admin,
            ])->render();

            // Write HTML to PDF
            $mpdf->WriteHTML($html);

            // Save PDF
            $mpdf->Output($pdfPath, \Mpdf\Output\Destination::FILE);

            // Verify PDF was created
            if (! File::exists($pdfPath)) {
                throw new \Exception("PDF file was not created");
            }

            // Download with cleanup
            return response()->download($pdfPath, $filename)
                ->deleteFileAfterSend(true);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error("Payment record not found: {$e->getMessage()}");
            abort(404, 'Payment record not found');
        } catch (\Exception $e) {
            Log::error('PDF generation failed: ' . $e->getMessage());
            abort(500, 'Failed to generate PDF. Please try again later.');
        }
    }

    public function processPayment(Request $request)
    {
        $request['auto_transfer'] = true;

        $validated = $request->validate([
            'invoice_id'            => 'required|exists:invoices,id',
            'final_amount'          => 'required|numeric',
            'customer_payment_date' => 'required|date|before_or_equal:today',
            'auto_transfer'         => 'boolean',
        ]);

        try {
            $invoice = Invoice::findOrFail($validated['invoice_id']);

            $transferResult = null;

            DB::transaction(function () use ($validated, $invoice, &$transferResult) {
                // Step 1: Save payment
                $payment = Payment::updateOrCreate(
                    ['invoice_id' => $validated['invoice_id']],
                    [
                        'user_id'               => $invoice->user_id,
                        'invoice_id'            => $validated['invoice_id'],
                        'final_amount'          => $validated['final_amount'],
                        'payment_date'          => now()->format('Y-m-d'),
                        'customer_payment_date' => $validated['customer_payment_date'],
                        'payment_method'        => 1,
                        'status'                => 'paid',
                    ]
                );

                // Step 2: Update invoice
                $invoice->status = 'paid';
                $invoice->save();

                // Step 3: Perform Stripe transfer
                if ($validated['auto_transfer']) {
                    $payment->setRelation('invoice', $invoice); // Needed for metadata

                    $transferResult = $this->stripeService->processPaymentTransfer($payment, false);

                    if (! $transferResult['success']) {
                        throw new \Exception('Transfer failed: ' . $transferResult['message']);
                    }
                    $invoice->user->notify(
                        new InvoiceStatusNotification($invoice, InvoiceStatusNotification::STATUS_PENDING_PAID, $validated['final_amount'])
                    );
                }
            });

            return response()->json([
                'success'     => true,
                'message'     => 'Payment processed successfully',
                'payment_id'  => Payment::where('invoice_id', $validated['invoice_id'])->first()->id,
                'transfer_id' => $transferResult['transfer_id'] ?? null,
            ]);

        } catch (\Exception $e) {
            Log::error('Payment processing failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Payment processing failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function unpaidInvoices(Request $request)
    {
        $invoices = Invoice::with(['broker', 'payment'])
            ->whereNotIn('status', ['paid', 'rejected'])
            ->latest('created_at')
            ->get();

        $invoices->each(function ($invoice) {
            // Check if payment exists
            if ($invoice->payment) {
                if ($invoice->payment->status === 'paid') {
                    $pendingAmount = 0;
                } else {
                    $invoice->payment_status = 'partially_paid';
                    $pendingAmount           = $invoice->payment->pending_amount - $invoice->payment->pending_factoring_fee;

                }
                $invoice->pending_amount = $pendingAmount;
            } else {
                $invoice->payment_status = 'unpaid';
                $invoice->pending_amount = $invoice->amount;
            }

            // Set badge color based on status
            $invoice->status_class = match ($invoice->payment_status) {
                'paid'           => 'success',
                'partially_paid' => 'warning',
                default          => 'danger',
            };
        });

        return view('admin.payments.unpaid', ['invoices' => $invoices]);
    }
    public function viewUnpaidInvoice($id)
    {
        $invoice = Invoice::with(['broker', 'payment'])->findOrFail($id);
        if ($invoice->payment) {
            $invoice->pending_amount = $invoice->payment->pending_amount - $invoice->payment->pending_factoring_fee;
            $invoice->payment_status = 'partially_paid';
        } else {
            $invoice->payment_status = 'unpaid';
            $invoice->pending_amount = $invoice->amount;
        }
        $invoice->status_class = match ($invoice->payment_status) {
            'paid' => 'success',
            'partially_paid' => 'warning',
            default => 'danger',
        };
        return view('admin.payments.view_unpaid_invoice', compact('invoice'));
    }

}
