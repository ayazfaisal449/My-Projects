<?php
namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\User;
use App\Notifications\InvoiceSubmitted;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class InvoiceController extends Controller
{
    public function index()
    {

        $invoices = Invoice::where('user_id', auth()->id())
            ->with(['broker'])
            ->latest()
            ->get();
        return view('client.invoices.index', compact('invoices'));
    }
    public function review($invoiceId)
    {
        // Logic to review a specific invoice
        $invoice = Invoice::where('id', $invoiceId)
            ->where('user_id', auth()->id())
            ->with(['broker', 'documents'])
            ->firstOrFail();
        $admin = User::role('admin')->with('businessInformation')->first();
        // dd($admin);

        return view('client.invoices.review', compact('invoiceId', 'invoice', 'admin'));
    }
    public function create()
    {
        $brokers = auth()->user()->brokers()
            ->where('status', 'approved')
            ->orderBy('code')
            ->get(['id', 'code', 'name']);

        return view('client.invoices.create', compact('brokers'));

    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'broker_id'      => 'required|exists:brokers,id',
            'due_date'       => 'required|date|after_or_equal:today',
            'customer_name'  => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'amount'         => 'required|numeric|min:0',
            'currency'       => 'required|string|size:3',
            'note'           => 'nullable|string',
            'documents'      => 'nullable|array',
            'documents.*'    => 'file|mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx|max:5120', // 5MB max
        ]);
        // dd error

        return DB::transaction(function () use ($validated, $request) {

            // Create invoice
            $invoice = Invoice::create([
                'user_id'        => auth()->id(),
                'broker_id'      => $validated['broker_id'],
                'due_date'       => $validated['due_date'],
                'customer_name'  => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'],
                'amount'         => $validated['amount'],
                'currency'       => strtoupper($validated['currency']),
                'note'           => $validated['note'],
                'status'         => 'pending',
            ]);

            // Handle document uploads
            if ($request->hasFile('documents')) {
                foreach ($request->file('documents') as $file) {
                    $uploadedFile = FileUploadService::upload($file, 'invoices/' . $invoice->id);

                    if ($uploadedFile) {
                        $invoice->documents()->create([
                            'name'      => $file->getClientOriginalName(),
                            'type'      => 'invoice',
                            'extension' => $file->getClientOriginalExtension(),
                            'path'      => $uploadedFile->uploaded_path . '/' . $uploadedFile->uploaded_name,
                        ]);
                    }
                }
            }
            $admins = User::role('admin')->get();

            Notification::send($admins, new InvoiceSubmitted($invoice));

            return redirect()->route('client.invoices.review', $invoice)
                ->with('success', 'Invoice created successfully.');
        });
    }
    public function edit($invoiceId)
    {
        $invoice = Invoice::where('id', $invoiceId)
            ->where('user_id', auth()->id())
            ->with(['broker', 'documents'])
            ->firstOrFail();

        $brokers = auth()->user()->brokers()
            ->where('status', 'approved')
            ->orderBy('code')
            ->get(['id', 'code', 'name']);

        return view('client.invoices.edit', compact('invoice', 'brokers'));
    }
    public function update(Request $request, $invoiceId)
    {

        $invoice = Invoice::where('id', $invoiceId)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $validated = $request->validate([
            'broker_id'          => 'required|exists:brokers,id',
            'due_date'           => 'required|date|after_or_equal:today',
            'customer_name'      => 'required|string|max:255',
            'customer_email'     => 'required|email|max:255',
            'customer_phone'     => 'required|string|max:20',
            'amount'             => 'required|numeric|min:0',
            'currency'           => 'required|string|size:3',
            'note'               => 'nullable|string',
            'documents'          => 'nullable|array',
            'documents.*'        => 'file|mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx|max:5120',
            'delete_documents'   => 'nullable|array',
            'delete_documents.*' => 'exists:documents,id',
        ]);

        return DB::transaction(function () use ($validated, $request, $invoice) {
            // Update invoice
            $invoice->update([
                'broker_id'      => $validated['broker_id'],
                'due_date'       => $validated['due_date'],
                'customer_name'  => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'],
                'amount'         => $validated['amount'],
                'currency'       => strtoupper($validated['currency']),
                'note'           => $validated['note'],
                'status'         => 'pending',
            ]);

            // Handle document deletions
            if (! empty($validated['delete_documents'])) {
                foreach ($validated['delete_documents'] as $documentId) {
                    $document = $invoice->documents()->find($documentId);
                    if ($document) {
                        FileUploadService::delete(str_replace('storage/', '', $document->path));
                        $document->delete();
                    }
                }
            }

            // Handle new document uploads
            if ($request->hasFile('documents')) {
                foreach ($request->file('documents') as $file) {
                    $uploadedFile = FileUploadService::upload($file, 'invoices/' . $invoice->id);

                    if ($uploadedFile) {
                        $invoice->documents()->create([
                            'name'      => $file->getClientOriginalName(),
                            'type'      => 'invoice',
                            'extension' => $file->getClientOriginalExtension(),
                            'path'      => $uploadedFile->uploaded_path . '/' . $uploadedFile->uploaded_name,
                        ]);
                    }
                }
            }
            // dd($request->all());
            return redirect()->route('client.invoices.edit', $invoice)
                ->with('success', 'Invoice updated successfully.');
        });
    }
    public function delete(Invoice $invoice)
    {
        if ($invoice->user_id != auth()->id()) {
            abort(403, 'Unauthorized action');
        }

        DB::transaction(function () use ($invoice) {
            foreach ($invoice->documents as $document) {
                FileUploadService::delete(str_replace('storage/', '', $document->path));
                $document->delete();
            }
            $invoice->delete();
        });

        return redirect()->route('client.invoices.index')
            ->with('success', 'Invoice deleted successfully');
    }
    public function downloadDocument(Invoice $invoice, $documentId)
    {
        $document = $invoice->documents()->findOrFail($documentId);
        $filePath = $document->path;
        return FileUploadService::download($filePath);
    }
    public function downloadAllDocuments(Invoice $invoice)
    {
        $admin = User::role('admin')->with('businessInformation')->first();
        $invoice->load('payment');
        $zipFileName = "invoice-{$invoice->invoice_no}-complete.zip";
        $zipPath     = storage_path("app/temp/{$zipFileName}");

        // Ensure temp directory exists
        if (! file_exists(dirname($zipPath))) {
            mkdir(dirname($zipPath), 0755, true);
        }

        $zip = new ZipArchive;
        if ($zip->open($zipPath, ZipArchive::CREATE) === true) {
            $hasFiles = false;

            // Generate PDF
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
                $html = view('client.invoices.pdf', [
                    'invoice' => $invoice,
                    'admin'   => $admin,
                ])->render();

                // Write HTML to PDF
                $mpdf->WriteHTML($html);

                // Save PDF
                $mpdf->Output($pdfPath, \Mpdf\Output\Destination::FILE);

                // Add PDF to zip
                $zip->addFile($pdfPath, "invoice-{$invoice->invoice_no}.pdf");
                $hasFiles = true;
            } catch (\Exception $e) {
                // Log error and continue without PDF
                Log::error('PDF generation failed: ' . $e->getMessage());
            }

            // Add documents if they exist
            foreach ($invoice->documents as $document) {
                $filePath = str_replace('storage/', '', $document->path);
                if (Storage::disk('public')->exists($filePath)) {
                    $zip->addFile(
                        Storage::disk('public')->path($filePath),
                        "documents/{$document->name}"
                    );
                    $hasFiles = true;
                }
            }

            $zip->close();

            // Clean up temporary PDF file
            if (file_exists($pdfPath)) {
                unlink($pdfPath);
            }

            if ($hasFiles) {
                return response()->download($zipPath)->deleteFileAfterSend(true);
            } else {
                // Clean up empty zip file
                if (file_exists($zipPath)) {
                    unlink($zipPath);
                }
                return back()->with('error', 'No files available for download');
            }
        }

        return back()->with('error', 'Failed to create zip file');
    }

}
