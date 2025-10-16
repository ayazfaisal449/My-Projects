<?php
namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Services\FileUploadService;

class DocumentController extends Controller
{
    public function index()
    {
        $documents = Document::where('type', 'admin')->get();
        return view('client.documents.index', compact('documents'));
    }
    public function showDocument($documentId)
    {
        $document = Document::findOrFail($documentId);
        return FileUploadService::view($document->path);
    }
    public function download($document)
    {
        $document = Document::findOrFail($document);
        return FileUploadService::download($document->path);
    }
}
