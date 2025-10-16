<?php
namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentResource;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    // GET: List all payments
    public function getPayments(Request $request)
    {
        $request->validate([
            'search' => 'sometimes|string|max:255',
        ]);

        $payments = $request->user()
            ->payments()
            ->with('invoice.broker')
            ->when($request->has('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    // Search by payment date
                    $q->whereDate('payment_date', 'like', "%{$search}%")
                    // Search by broker code
                        ->orWhereHas('invoice.broker', function ($q) use ($search) {
                            $q->where('code', 'like', "%{$search}%");
                        })
                    // Search by invoice number
                        ->orWhereHas('invoice', function ($q) use ($search) {
                            $q->where('invoice_no', 'like', "%{$search}%");
                        });
                });
            })
            ->latest('payment_date')
            ->get();

        return PaymentResource::collection($payments);
    }

    // POST: Get payment details
    public function getPaymentDetails(Request $request)
    {
        $request->validate([
            'payment_id' => 'required|exists:payments,id',
        ]);

        $payment = Payment::with('invoice.broker')
            ->findOrFail($request->payment_id);

        // $this->authorize('view', $payment);

        return new PaymentResource($payment);
    }

    // POST: Download payment PDF
    public function downloadPayment(Request $request)
    {
        $request->validate([
            'payment_id' => 'required|exists:payments,id',
        ]);

        try {
            $payment = Payment::with(['invoice.broker'])
                ->findOrFail($request->payment_id);

            // $this->authorize('view', $payment);

            $admin = User::role('admin')
                ->with('businessInformation')
                ->firstOrFail();

            $tempDir = storage_path('app/temp');
            if (! File::exists($tempDir)) {
                File::makeDirectory($tempDir, 0755, true);
            }

            $filename = "payment-invoice-{$payment->invoice->invoice_no}-" . time() . '.pdf';
            $pdfPath  = storage_path("app/temp/{$filename}");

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
            $mpdf->WriteHTML($html);
            $mpdf->Output($pdfPath, \Mpdf\Output\Destination::FILE);

            if (! File::exists($pdfPath)) {
                throw new \Exception("PDF file was not created");
            }

            return response()->download($pdfPath, $filename)
                ->deleteFileAfterSend(true);

        } catch (\Exception $e) {
            Log::error('PDF generation failed: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to generate PDF'], 500);
        }
    }
}
