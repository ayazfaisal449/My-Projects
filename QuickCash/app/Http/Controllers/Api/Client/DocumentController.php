<?php
namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Controller;
use App\Http\Resources\DocumentResource;
use App\Models\Document;
use App\Services\FileUploadService;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    // GET: List all admin documents
    public function getDocuments(Request $request)
    {
        $request->validate([
            'name' => 'sometimes|string|max:255',
        ]);

        $documents = Document::where('type', 'admin')
            ->when($request->has('name'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->name . '%');
            })
            ->get();

        return DocumentResource::collection($documents);
    }

    // GET: View document content (inline display)
    public function viewDocument($documentId)
    {
        $document = Document::findOrFail($documentId);
        return FileUploadService::view($document->path);
    }

    // GET: Download document file
    public function downloadDocument($documentId)
    {
        $document = Document::findOrFail($documentId);
        return FileUploadService::download($document->path);
    }
}
