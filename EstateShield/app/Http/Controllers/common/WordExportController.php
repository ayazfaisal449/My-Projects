<?php

namespace App\Http\Controllers\common;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use App\Models\ClientCase;
use App\Models\Templates;
use App\Models\DocumentManager;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpWord\Shared\Html;


class WordExportController extends Controller
{
    //
    function generateWordFile(Request $request, $id, $caseId, $povidId)
    {
        // Decrypt the ID and retrieve the case
        $tempId = decrypt($id);
        $clientcase = ClientCase::findOrFail($caseId);
        $clientId = $clientcase->client_id;

        // Retrieve the template and associated data
        $temps = DB::table('case_template_selected')
            ->where('template_id', $tempId)
            ->where('case_id', $caseId)
            ->first();

        $wordname = Templates::where('id', $tempId)->value('title');

        $htmlContent = view('common.word_view', compact('temps', 'clientcase', 'wordname'))->render();

        // Suppress XML errors and manually handle them
        libxml_use_internal_errors(true);

        // Initialize DOMDocument
        $dom = new \DOMDocument();
        $dom->encoding = 'UTF-8';

        // Load HTML content into DOMDocument
        $dom->loadHTML(mb_convert_encoding($htmlContent, 'HTML-ENTITIES', 'UTF-8'), LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

        // Check and clear any errors
        $errors = libxml_get_errors();
        libxml_clear_errors();

        if (!empty($errors)) {
            foreach ($errors as $error) {
                echo "Error: ", $error->message, " at line ", $error->line, "\n";
            }
            // Optionally, you could clean or fix the HTML here if necessary
        }

        // Initialize PhpWord
        $phpWord = new PhpWord();
        $section = $phpWord->addSection();

        // Pass clean HTML to PhpWord
        Html::addHtml($section, $dom->saveHTML(), false, true);

        // Generate a dynamic file name based on a timestamp
        $dynamicFileName = $wordname . time() . '.docx';

        // Define the file path
        $filePath = public_path('word/documents/' . $dynamicFileName);

        // Ensure directory exists, create it if necessary
        $directory = dirname($filePath);
        if (!is_dir($directory)) {
            if (!mkdir($directory, 0755, true)) {
                die("Failed to create directory: $directory");
            }
        }

        // Create writer and save the document
        $writer = IOFactory::createWriter($phpWord, 'Word2007');

        // Save the document to the specified path
        try {
            $writer->save($filePath);
            echo "Document saved successfully at $filePath";
        } catch (\Exception $e) {
            echo "Failed to save document: " . $e->getMessage();
        }
    }
}
