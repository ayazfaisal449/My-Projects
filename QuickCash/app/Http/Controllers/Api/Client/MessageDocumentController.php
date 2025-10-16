<?php
namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Controller;
use App\Models\MessageDocument;
use App\Services\FileUploadService;
use Illuminate\Http\Request;

class MessageDocumentController extends Controller
{
    // GET: Download message document
    public function download(Request $request)
    {
        $request->validate([
            'document_id' => 'required|exists:message_documents,id',
        ]);

        $document = MessageDocument::find($request->document_id);
        // $this->authorize('view', $document->message);

        return FileUploadService::download($document->path);
    }
}
