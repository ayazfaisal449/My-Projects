<?php

namespace App\Http\Controllers\common;

use App\Http\Controllers\Controller;
use App\Models\Templates;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Models\DocumentManager;
use App\Models\AdvanceMedicalDirectives;
use App\Models\ClientCase;
use App\Models\Documents;
use App\Models\OnboardingBasicInformation;
use App\Models\Task;
use App\Models\TaskComment;
use App\Models\TeamExecutor;
use App\Models\TeamFinancialAgent;
use App\Models\TeamGuardian;
use App\Models\TeamHealthcareAgent;
use App\Models\TrustBusinessIntrest;
use App\Models\TrustFinancialAssets;
use App\Models\TrustLifeInsurance;
use App\Models\TrustRealEstate;
use App\events\SetNotification;
use App\Models\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use GuzzleHttp\Client;

class PdfController extends Controller
{
    public function print(Request $request, $id, $caseId, $povidId)
    {
         try{
            DB::beginTransaction();
        $stage = 8;
        $tempId = decrypt($id);
        $clientcase = ClientCase::findOrFail($caseId);
        $clientId = $clientcase->client_id;
        $temps = DB::table('case_template_selected')->where('template_id', $tempId)->where('case_id', $caseId)->first();

        $pdfname = Templates::where('id', $tempId)->value('title');
        //    $pdf = PDF::loadView('common.pdf_view', compact('temps','clientcase','pdfname'));
        $totalPages = 0;
        $pdf = PDF::loadView('common.pdf_view', compact('temps', 'clientcase', 'pdfname'))
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true);

        // Render the PDF first to calculate the total number of pages
        $pdf->render();

        // Get the canvas object after rendering
        $canvas = $pdf->getCanvas();

        // Get the total number of pages
        $totalPages = $pdf->getCanvas()->get_page_count();

        // Add page number and total pages dynamically for each page
        $canvas->page_text(500, 800, 'Page {PAGE_NUM} of ' . $totalPages, null, 12, [0, 0, 0]);


        //store pdf in local assets
        // $dynamicFileName = $pdfname . time() . '.pdf';

        // // Store the PDF in the public directory
        // $pdfPath = public_path('templates/documents/' . $dynamicFileName);
        // $pdf->save($pdfPath);
        //store on dropbox

        $dynamicFileName = $pdfname . '_' . time() . '.pdf';
            // Save PDF to a temporary local file
            $tempPdfPath = sys_get_temp_dir() . '/' . $dynamicFileName;
            $pdf->save($tempPdfPath);
            // Define Dropbox paths
            $dropboxPdfPath = 'templates/documents/' . $dynamicFileName . '.pdf';
            $dropboxDocxPath = 'templates/documents/' . $dynamicFileName . '.docx';

            // Upload PDF to Dropbox
            $accessToken = getValidDropboxAccessToken();
            if (!$accessToken) {
                return response()->json(['error' => 'Dropbox authentication failed'], 401);
            }
            Storage::disk('dropbox')->put($dropboxPdfPath, file_get_contents($tempPdfPath));

            // Store PDF information in the database
            $data = [
                'name' => $dynamicFileName . '.pdf',
                'file_type' => 'pdf',
                'file' => $dropboxPdfPath,
                'document_type' => 3,
                'added_by' => Auth::id(),
                'client_id' => $clientId,
                'case_id' => $caseId,
                'selected_temp_id' => $povidId,
            ];
            DocumentManager::create($data);
        DB::table('case_template_selected')->where('id', $povidId)
            ->update(['is_pdfgenerate' => 1,]);

        // Convert PDF to base64
        $pdfContent = file_get_contents($tempPdfPath);
        $base64Pdf = base64_encode($pdfContent);

        // Use Guzzle to send a POST request to ConvertAPI
        $wordClient = new Client();
        $response = $wordClient->post('https://v2.convertapi.com/convert/pdf/to/docx', [
            'query' => ['Secret' => 'secret_iTD1PxExgBbcp7wa'],
            'json' => [
                'Parameters' => [
                    [
                        'Name' => 'File',
                        'FileValue' => [
                            'Name' => $dynamicFileName,
                            'Data' => $base64Pdf,
                        ],
                    ],
                    [
                        'Name' => 'StoreFile',
                        'Value' => true,
                    ],
                ],
            ],
        ]);

        // Parse the response
        $responseBody = json_decode($response->getBody(), true);

        // Extract the Word file URL from the response
        if (isset($responseBody['Files'][0]['Url'])) {
            $wordUrl = $responseBody['Files'][0]['Url'];

             // Download the Word file content
             $wordContent = file_get_contents($wordUrl);

             // Upload DOCX to Dropbox
             $accessToken = getValidDropboxAccessToken();
             if (!$accessToken) {
                 return response()->json(['error' => 'Dropbox authentication failed'], 401);
             }
             Storage::disk('dropbox')->put($dropboxDocxPath, $wordContent);

             // Store DOCX information in the database
             $wordData = [
                 'name' => $dynamicFileName . '.docx',
                 'file_type' => 'docx',
                 'file' => $dropboxDocxPath,
                 'document_type' => 3,
                 'added_by' => Auth::id(),
                 'client_id' => $clientId,
                 'case_id' => $caseId,
                 'selected_temp_id' => $povidId,
             ];
             DocumentManager::create($wordData);
         }

         // Delete the temporary local PDF file
         unlink($tempPdfPath);
        //Email Notification
        $sendNotification = new SetNotification();
        $useremail = $clientcase->manager->email ?? '';
        //  $useremail= 'm.jawadkhan020@gmail.com';
        $assignTo_name = $clientcase->manager->full_name ?? '';
        $client['assignTo'] = $assignTo_name ?? '';
        $client['message'] = 'A PDF document has been generated by an attorney. Please log into MyEstateShield
         and prepare the document for electronic signatures in DocuSign.';
        $client['url'] = route('casemanager.ckanban.case', [$caseId, 7]);
        $client['subject'] = 'set up for Electronic Signature';
        $sendNotification->TaskNotification($client, $useremail);
        //notification store
        $notification = new Notification([
            'heading' => 'PDF generated',
            'message' => 'A PDF document has been generated by an attorney and ready for electronic signatures',
            'user_id' => Auth::id(),
            'sender_id' => Auth::id(),
            'is_read' => 0,
            'channel_name' => "notification",
            'event_name' => "notificationSent",
            'receiver_id' => $clientcase->manager_id,
            'stage' => 7,
        ]);
        $clientcase->notifications()->save($notification);
        DB::commit();
        return redirect()->route('attorney.ckanban.case', [$caseId, $stage])->with('info', 'PDF Generated Successfully!!');
        } catch (\Throwable $th) {
        DB::rollBack();

         return back()->with('error','Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }

    }
}
