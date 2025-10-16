<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use App\Notifications\InvoiceStatusNotification;
use App\Services\FileUploadService;
use App\Services\StripeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class InvoiceController extends Controller
{
    protected $stripeService;

    public function __construct(StripeService $stripeService)
    {
        $this->stripeService = $stripeService;
    }
    public function index()
    {
        // Current period counts
        $totalInvoices    = Invoice::where('status', 'pending')->count();
        $approvedInvoices = Invoice::where('status', 'approved')->count();
        $rejectedInvoices = Invoice::where('status', 'rejected')->count();

        // Previous period counts (e.g., last month)
        $previousTotal    = Invoice::where('created_at', '<', now()->subMonth())->count();
        $previousApproved = Invoice::where('status', 'approved')
            ->where('created_at', '<', now()->subMonth())->count();
        $previousRejected = Invoice::where('status', 'rejected')
            ->where('created_at', '<', now()->subMonth())->count();

        // Calculate percentage changes
        $totalChange    = $previousTotal > 0 ? round(($totalInvoices - $previousTotal) / $previousTotal * 100) : 0;
        $approvedChange = $previousApproved > 0 ? round(($approvedInvoices - $previousApproved) / $previousApproved * 100) : 0;
        $rejectedChange = $previousRejected > 0 ? round(($rejectedInvoices - $previousRejected) / $previousRejected * 100) : 0;

        $invoices = Invoice::with(['broker' => function ($query) {
            $query->select('id', 'code'); // Assuming broker_code exists in brokers table
        }])
            ->orderBy('created_at', 'desc')
            ->get();
        $pendingInvoices = Invoice::where('status', 'pending')
            ->with('broker')
            ->orderBy('created_at', 'desc')
            ->get();
        return view('admin.invoices.index', [
            'totalInvoices'    => $totalInvoices,
            'approvedInvoices' => $approvedInvoices,
            'rejectedInvoices' => $rejectedInvoices,
            'totalChange'      => $totalChange,
            'approvedChange'   => $approvedChange,
            'rejectedChange'   => $rejectedChange,
            'invoices'         => $invoices,
            'pendingInvoices'  => $pendingInvoices,
        ]);
    }
    public function view($id)
    {
        $invoice = Invoice::where('id', $id)
            ->with(['broker', 'documents', 'payment'])
            ->firstOrFail();
        $admin = auth()->user()->load('businessInformation')->first();

        return view('admin.invoices.view', compact('invoice', 'admin'));
    }

    public function downloadDocument(Invoice $invoice, $documentId)
    {
        $document = $invoice->documents()->findOrFail($documentId);
        $filePath = $document->path;
        return FileUploadService::download($filePath);
    }

    public function downloadAllDocuments(Invoice $invoice)
    {
        $admin = auth()->user()->load('businessInformation')->first();
        $invoice->load('payment');
        $zipFileName = "invoice-{$invoice->invoice_no}-complete.zip";
        $zipPath     = storage_path("app/temp/{$zipFileName}");

        // Ensure temp directory exists
        if (! file_exists(dirname($zipPath))) {
            mkdir(dirname($zipPath), 0755, true);
        }

        $zip = new ZipArchive;
        if ($zip->open($zipPath, ZipArchive::CREATE) === true) {

            // Generate PDF using mPDF
            $pdfPath = storage_path("app/temp/invoice-{$invoice->invoice_no}.pdf");

            try {
                // Create mPDF instance
                $mpdf = new \Mpdf\Mpdf([
                    'mode'          => 'utf-8',
                    'format'        => 'A4',
                    'orientation'   => 'P',
                    'margin_left'   => 12,
                    'margin_right'  => 12,
                    'margin_top'    => 12,
                    'margin_bottom' => 12,
                    'default_font'  => 'dejavusans',
                ]);

                // Generate the HTML content
                $html = view('admin.invoices.pdf', [
                    'invoice' => $invoice,
                    'admin'   => $admin,
                ])->render();

                // Write HTML to PDF
                $mpdf->WriteHTML($html);

                // Save PDF
                $mpdf->Output($pdfPath, \Mpdf\Output\Destination::FILE);

                // Add PDF to zip
                $zip->addFile($pdfPath, "invoice-{$invoice->invoice_no}.pdf");

            } catch (\Exception $e) {
                // Log error and continue without PDF
                Log::error('PDF generation failed: ' . $e->getMessage());
            }

            // Add all document files to zip
            foreach ($invoice->documents as $document) {
                $filePath = str_replace('storage/', '', $document->path);
                if (Storage::disk('public')->exists($filePath)) {
                    $zip->addFile(
                        Storage::disk('public')->path($filePath),
                        "documents/{$document->name}"
                    );
                }
            }

            $zip->close();

            // Clean up temporary PDF file
            if (file_exists($pdfPath)) {
                unlink($pdfPath);
            }

            return response()->download($zipPath)->deleteFileAfterSend(true);
        }

        return back()->with('error', 'Failed to create zip file');
    }

    public function approve(Request $request)
    {
        try {
            $request->validate([
                'invoice_id' => 'required|exists:invoices,id',
            ]);

            $invoice = Invoice::findOrFail($request->invoice_id);
            $invoice->update(['status' => 'approved']);
            $invoice->user->notify(
                new InvoiceStatusNotification($invoice, InvoiceStatusNotification::STATUS_APPROVED)
            );
            return response()->json([
                'success'    => true,
                'message'    => 'Invoice approved successfully',
                'invoice_id' => $invoice->id,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function reject(Request $request)
    {
        try {
            $request->validate([
                'invoice_id' => 'required|exists:invoices,id',
            ]);

            $invoice = Invoice::findOrFail($request->invoice_id);
            $invoice->update(['status' => 'rejected']);

            $invoice->user->notify(
                new InvoiceStatusNotification($invoice, InvoiceStatusNotification::STATUS_REJECTED)
            );

            return response()->json([
                'success'    => true,
                'message'    => 'Invoice rejected successfully',
                'invoice_id' => $invoice->id,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
    public function requested(Request $request)
    {
        try {
            $request->validate([
                'invoice_id' => 'required|exists:invoices,id',
            ]);

            $invoice = Invoice::findOrFail($request->invoice_id);
            $invoice->update(['status' => 'requested']);

            $invoice->user->notify(
                new InvoiceStatusNotification($invoice, InvoiceStatusNotification::STATUS_REQUESTED)
            );

            return response()->json([
                'success'    => true,
                'message'    => 'Invoice requested successfully',
                'invoice_id' => $invoice->id,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

// Optional: Add this for counter updates
    public function getCounts()
    {
        return response()->json([
            'success'  => true,
            'total'    => Invoice::count(),
            'pending'  => Invoice::where('status', 'pending')->count(),
            'approved' => Invoice::where('status', 'approved')->count(),
        ]);
    }
    public function details($id)
    {
        $invoice = Invoice::findOrFail($id);

        return response()->json([
            'success'    => true,
            'amount'     => $invoice->amount,
            'currency'   => $invoice->currency,
            'invoice_no' => $invoice->invoice_no,
        ]);
    }
    public function processPayment(Request $request)
    {
        $request['auto_transfer'] = true;
        $validated                = $request->validate([
            'invoice_id'       => 'required|exists:invoices,id',
            'advance_received' => 'required|numeric',
            'factoring_fee'    => 'required|numeric',
            'auto_transfer'    => 'boolean',
        ]);

        try {
            $payment        = null;
            $invoice        = null;
            $transferResult = null;
            DB::transaction(function () use ($validated, &$payment, &$invoice, &$transferResult) {
                // Fetch and update invoice
                $invoice         = Invoice::findOrFail($validated['invoice_id']);
                $invoice->status = 'partially_paid';
                $invoice->save();

                // Create or update payment
                $payment = Payment::updateOrCreate(
                    ['invoice_id' => $validated['invoice_id']],
                    [
                        'user_id'          => $invoice->user_id,
                        'invoice_id'       => $validated['invoice_id'],
                        'advance_received' => $validated['advance_received'],
                        'factoring_fee'    => $validated['factoring_fee'],
                        'payment_date'     => now()->format('Y-m-d'),
                        'payment_method'   => 1,
                        'status'           => 'partially_paid',
                    ]
                );

                $autoTransfer = $validated['auto_transfer'] ?? true;

                if ($autoTransfer) {
                    $payment->setRelation('invoice', $invoice); // Optional: needed if invoice used in metadata

                    $transferResult = $this->stripeService->processPaymentTransfer($payment, true);

                    if (! $transferResult['success']) {
                        throw new \Exception('Transfer failed: ' . $transferResult['message']);
                    }
                    $invoice->user->notify(
                        new InvoiceStatusNotification($invoice, InvoiceStatusNotification::STATUS_ADVANCE_PAID, $validated['advance_received'])
                    );
                }
            });

            // Default to true if not passed

            return response()->json([
                'success' => true,
                'message' => 'Payment processed successfully',
            ]);

        } catch (\Exception $e) {
            Log::error('Payment processing failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Payment processing failed: ' . $e->getMessage(),
            ], 500);
        }
    }

}
