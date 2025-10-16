<?php
namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function index()
    {

        $user = Auth::user();

        $payments = $user->payments()
            ->with('invoice.broker')
            ->latest('payment_date')->get();

        return view('client.payments.index', compact('payments'));
    }

    public function view($id)
    {
        $payment = Payment::with('invoice.broker')
            ->findOrFail($id);
        if ($payment->status === 'paid') {
            $payment->pendingAmountToPay = 0;
        } else {
            $payment->pendingAmountToPay = $payment->pending_amount - $payment->pending_factoring_fee;
        }

        $payment->badgeClass = $payment->status === 'unpaid' ? 'danger' :
        ($payment->status === 'partially_paid' ? 'warning' : 'success');
        return view('client.payments.view', compact('payment'));
    }
    public function download($id)
    {
        try {
            // Load payment with relationships
            $payment = Payment::with(['invoice.broker'])
                ->findOrFail($id);

            $admin = User::role('admin')
                ->with('businessInformation')
                ->firstOrFail();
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

}
