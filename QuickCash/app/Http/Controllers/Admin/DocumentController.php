<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index()
    {
        $documents = Document::where('type', 'admin')->get();

        return view('admin.documents.index', compact('documents'));
    }
    public function create()
    {

        return view('admin.documents.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'document_name' => 'required|string|max:255',
            'create_date'   => 'required|date',
            'files'         => 'required|array|max:5',                                   // Limit to 5 files
            'files.*'       => 'required|file|mimes:pdf,doc,docx,xls,xlsx,txt|max:2048', // 2MB max per file
        ], [
            'files.required' => 'Please upload at least one document',
            'files.max'      => 'You can upload maximum 5 files at once',
            'files.*.mimes'  => 'Only PDF, Word, Excel, and text files are allowed',
            'files.*.max'    => 'File size must be less than 2MB',
        ]);

        try {
            foreach ($request->file('files') as $file) {
                $uploadedFile = FileUploadService::upload($file, 'documents');

                if ($uploadedFile) {
                    auth()->user()->documents()->create([
                        'name'       => $request->document_name,
                        'type'       => 'admin',
                        'extension'  => $file->getClientOriginalExtension(),
                        'path'       => $uploadedFile->uploaded_path . '/' . $uploadedFile->uploaded_name,
                        'created_at' => $request->create_date,
                    ]);
                }
            }

            return redirect()->route('admin.documents.index')->with('success', 'Documents uploaded successfully');
        } catch (\Exception $e) {
            dd($e->getMessage());
            return redirect()->back()->with('error', 'Error uploading documents: ' . $e->getMessage());
        }
    }
    public function edit(Document $document)
    {
        // Authorization check - ensure user owns the document
        if ($document->documentable_id !== auth()->id()) {
            abort(403, 'Unauthorized action');
        }

        return view('admin.documents.edit', compact('document'));
    }

    public function update(Request $request, Document $document)
    {
        // Authorization check
        if ($document->documentable_id !== auth()->id()) {
            abort(403, 'Unauthorized action');
        }

        $request->validate([
            'document_name' => 'required|string|max:255',
            'create_date'   => 'required|date',
            'file'          => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:2048',
        ]);

        try {
            $data = [
                'name'       => $request->document_name,
                'created_at' => $request->create_date,
            ];

            // Handle file update if new file was uploaded
            if ($request->hasFile('file')) {
                // Delete old file
                if (Storage::exists($document->path)) {
                    Storage::delete($document->path);
                }

                // Upload new file
                $uploadedFile = FileUploadService::upload($request->file('file'), 'documents');

                if ($uploadedFile) {
                    $data['extension'] = $request->file('file')->getClientOriginalExtension();
                    $data['path']      = $uploadedFile->uploaded_path . '/' . $uploadedFile->uploaded_name;
                }
            }

            $document->update($data);

            return redirect()->route('admin.documents.index')
                ->with('success', 'Document updated successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating document: ' . $e->getMessage())
                ->withInput();
        }
    }
    public function destroy(Document $document)
    {
        try {
            // Check if the document belongs to the current user
            if ($document->documentable_id !== auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized action',
                ], 403);
            }

            if (Storage::exists($document->path)) {
                Storage::delete($document->path);
            }

            $document->delete();

            return response()->json([
                'success' => true,
                'message' => 'Document deleted successfully',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting document: ' . $e->getMessage(),
            ], 500);
        }
    }

}
