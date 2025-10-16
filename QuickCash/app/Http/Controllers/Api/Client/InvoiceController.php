<?php
namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Client\InvoiceRequest;
use App\Http\Resources\InvoiceCollection;
use App\Http\Resources\InvoiceResource;
use App\Models\Invoice;
use App\Models\User;
use App\Services\FileUploadService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class InvoiceController extends Controller
{
    // GET: List invoices (with optional filters)
    public function getInvoices(Request $request)
    {
        $request->validate([
            'per_page'      => 'sometimes|integer|min:1|max:100',
            'customer_name' => 'sometimes|string|max:255',
            'status'        => 'sometimes|string|in:pending,paid,overdue',
            'broker_id'     => 'sometimes|exists:brokers,id',
        ]);

        $invoices = Invoice::where('user_id', auth()->id())
            ->with(['broker', 'documents'])
            ->when($request->has('customer_name'), function ($query) use ($request) {
                $query->where('customer_name', 'like', '%' . $request->customer_name . '%');
            })
            ->when($request->has('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->when($request->has('broker_id'), function ($query) use ($request) {
                $query->where('broker_id', $request->broker_id);
            })
            ->latest()
            ->paginate($request->per_page ?? 15);

        return new InvoiceCollection($invoices);
    }

    // GET: Single invoice details
    public function getInvoiceDetails(Request $request)
    {
        $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
        ]);

        $invoice = Invoice::with(['broker', 'documents', 'payment'])->findOrFail($request->invoice_id);
        // $this->authorize('view', $invoice);

        return new InvoiceResource($invoice);
    }

    // POST: Create new invoice
    public function createInvoice(InvoiceRequest $request)
    {
        return DB::transaction(function () use ($request) {
            $dueDate = Carbon::createFromFormat('d-m-Y', $request->due_date)->format('Y-m-d');
            $invoice = Invoice::create([
                'user_id'        => auth()->id(),
                'broker_id'      => $request->broker_id,
                'due_date'       => $dueDate,
                'customer_name'  => $request->customer_name,
                'customer_email' => $request->customer_email,
                'customer_phone' => $request->customer_phone,
                'amount'         => $request->amount,
                'currency'       => strtoupper($request->currency),
                'note'           => $request->note,
                'status'         => 'pending',
            ]);

            if ($request->hasFile('documents')) {
                $this->uploadDocuments($invoice, $request->file('documents'));
            }

            return new InvoiceResource($invoice->load(['broker', 'documents']));
        });
    }

    // POST: Update existing invoice
    public function updateInvoice(InvoiceRequest $request)
    {
        $request->validate([
            'invoice_id' => 'required|exists:invoices,id',

        ]);

        $invoice = Invoice::findOrFail($request->invoice_id);
        // $this->authorize('update', $invoice);

        return DB::transaction(function () use ($request, $invoice) {
            $dueDate = Carbon::createFromFormat('d-m-Y', $request->due_date)->format('Y-m-d');
            $invoice->update([
                'broker_id'      => $request->broker_id,
                'due_date'       => $dueDate,
                'customer_name'  => $request->customer_name,
                'customer_email' => $request->customer_email,
                'customer_phone' => $request->customer_phone,
                'amount'         => $request->amount,
                'currency'       => strtoupper($request->currency),
                'note'           => $request->note,
                'status'         => 'pending',
            ]);

            if ($request->has('delete_documents')) {
                $this->deleteDocuments($invoice, $request->delete_documents);
            }

            if ($request->hasFile('documents')) {
                $this->uploadDocuments($invoice, $request->file('documents'));
            }

            return new InvoiceResource($invoice->load(['broker', 'documents']));
        });
    }

    // POST: Delete invoice
    public function deleteInvoice(Request $request)
    {
        $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
        ]);

        $invoice = Invoice::findOrFail($request->invoice_id);
        // $this->authorize('delete', $invoice);

        DB::transaction(function () use ($invoice) {
            foreach ($invoice->documents as $document) {
                FileUploadService::delete(str_replace('storage/', '', $document->path));
                $document->delete();
            }
            $invoice->delete();
        });

        return response()->json(['message' => 'Invoice deleted successfully']);
    }

    // GET: Download single document
    public function downloadInvoiceDocument(Request $request)
    {
        $request->validate([
            'invoice_id'  => 'required|exists:invoices,id',
            'document_id' => 'required|exists:documents,id',
        ]);

        $invoice = Invoice::findOrFail($request->invoice_id);
        // $this->authorize('view', $invoice);

        $document = $invoice->documents()->findOrFail($request->document_id);
        return FileUploadService::download($document->path);
    }

    // GET: Download all documents as ZIP
    public function downloadAllInvoiceDocuments(Request $request)
    {
        $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
        ]);
        $admin   = User::role('admin')->with('businessInformation')->first();
        $invoice = Invoice::findOrFail($request->invoice_id);
        // $this->authorize('view', $invoice);

        $zipFileName = "invoice-{$invoice->invoice_no}-complete.zip";
        $zipPath     = storage_path("app/temp/{$zipFileName}");

        if (! file_exists(dirname($zipPath))) {
            mkdir(dirname($zipPath), 0755, true);
        }

        $zip = new ZipArchive;
        if ($zip->open($zipPath, ZipArchive::CREATE) === true) {
            $hasFiles = false;
            $pdfPath  = storage_path("app/temp/invoice-{$invoice->invoice_no}.pdf");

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

                $mpdf->WriteHTML(view('client.invoices.pdf', compact('invoice', 'admin'))->render());
                $mpdf->Output($pdfPath, 'F');
                $zip->addFile($pdfPath, "invoice-{$invoice->invoice_no}.pdf");
                $hasFiles = true;
            } catch (\Throwable $th) {
                Log::error($th->getMessage());
            }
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

            if ($hasFiles) {
                return response()->download($zipPath)->deleteFileAfterSend(true);
            } else {
                if (file_exists($zipPath)) {
                    unlink($zipPath);
                }
                return response()->json(['message' => 'No files available for download'], 404);
            }
        }

        return response()->json(['message' => 'Failed to create zip file'], 500);
    }

    // Helper: Upload documents
    protected function uploadDocuments($invoice, $files)
    {
        foreach ($files as $file) {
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

    // Helper: Delete documents
    protected function deleteDocuments($invoice, $documentIds)
    {
        foreach ($documentIds as $documentId) {
            $document = $invoice->documents()->find($documentId);
            if ($document) {
                FileUploadService::delete(str_replace('storage/', '', $document->path));
                $document->delete();
            }
        }
    }
}
