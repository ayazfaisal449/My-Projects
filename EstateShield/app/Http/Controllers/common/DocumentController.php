<?php

namespace App\Http\Controllers\common;

use App\Http\Controllers\Controller;
use App\Models\DocumentManager;
use App\Models\ClientCase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\events\SetNotification;
use App\Models\DropboxSetting;
use App\Models\GavelDocument;
use App\Models\GavelDocumentTracking;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;


class DocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function forceDownload($fileName)
    {
        try {
            $filePath = 'templates/documents/' . $fileName;
            $temporaryLink = getDropboxTemporaryLink($filePath);

            if (!$temporaryLink) {
                // abort(404, 'File not found.');
                return back()->with('error', 'File not found');
            }

            $response = Http::get($temporaryLink);

            if (!$response->successful()) {
                abort(500, 'Failed to fetch file.');
            }

            return response($response->body(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            ]);
        } catch (\Throwable $th) {
            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {


        // $validator = Validator::make($request->all(), [
        //     'file' => 'required|file|max:15360', // 15 MB limit
        // ], [
        //     'file.max' => 'The file you are attempting to upload exceeds the 15 MB size limit.',
        // ]);
        $validator = Validator::make($request->all(), [
            'file' => 'required|file',
        ]);

        if ($validator->fails()) {
            $errorMessages = $validator->messages()->first(); // Get the first validation error message
            return back()->with('error', 'Validation Error: ' . $errorMessages)->withInput();
        }

        try {
            DB::beginTransaction();
            $stage = 8;
            $data = $request->all();
            if ($request->hasFile('file')) {
                //

                $data['name'] = ($request->file)->getClientOriginalName();
                $data['name'] = pathinfo($data['name'], PATHINFO_FILENAME);
                $data['file_type'] = ($request->file)->getClientOriginalExtension();
                // $file = Storage::disk('public')->put('cases/' . $data['client_id'] . '/documents/', $request->file);
                // $file = basename($file);
                // $data['file'] = '/cases/' . $data['client_id'] . '/documents/' . $file;
                // Store file on Dropbox
                //check is access token is expired or not
                $accessToken = getValidDropboxAccessToken();
                if (!$accessToken) {
                    return response()->json(['error' => 'Dropbox authentication failed'], 401);
                }

                // $filePath = 'cases/' . $data['client_id'] . '/documents/' . $request->file->getClientOriginalName();
                // Storage::disk('dropbox')->putFileAs('', $request->file, $filePath);
                // Update config and force rebind
                rebindDropboxDiskWithNewToken($accessToken);
                $file = $request->file('file');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $filePath = 'templates/documents/' . $fileName;
                Storage::disk('dropbox')->put($filePath, file_get_contents($file));
                $data['file'] = $filePath;
            }
            $newDoc = DocumentManager::create($data);
            if ($request->filled('gavel_document_id') && $request->document_type == 4) {
                $gavelDoc = GavelDocument::findOrFail($request->gavel_document_id);
                $gavelDoc->current_stage_status = 'document_drafted';
                $gavelDoc->save();

                $gavelTracking = new GavelDocumentTracking();
                $gavelTracking->gavel_document_id = $request->gavel_document_id;
                $gavelTracking->action_user_id = Auth::id();
                $gavelTracking->stage_status = 'document_drafted';
                $gavelTracking->save();
            }

            DB::commit();


            $infoMessage = 'Document Store Successfully!!';

            if ($data['document_type'] == 3 && ($data['active_step'] ?? null) == '3b') {
                $activeStep = $data['active_step'];
                $clientId = encrypt($data['client_id']);

                switch (true) {
                    case auth()->user()->hasRole('Admin'):
                        return redirect()->to(route('admin.client.show', [$clientId]) . '?step=' . $activeStep)->with('info', $infoMessage);

                    case auth()->user()->hasRole('Case Manager'):
                        return redirect()->to(route('casemanager.clients.show', [$clientId]) . '?step=' . $activeStep)->with('info', $infoMessage);

                    case auth()->user()->hasRole('Attorney'):
                        return back()->with('info', $infoMessage);
                }

                return back()->with('info', $infoMessage);
            }

            if ($data['document_type'] == 3) {
                $caseId = $data['case_id'];

                if (auth()->user()->hasRole('Admin')) {
                    return redirect()->route('admin.ckanban.case', [$caseId, $stage])->with('info', $infoMessage);
                } elseif (auth()->user()->hasRole('Case Manager')) {
                    return redirect()->route('casemanager.ckanban.case', [$caseId, $stage])->with('info', $infoMessage);
                } elseif (auth()->user()->hasRole('Client')) {
                    return redirect()->route('client.cases.show', [encrypt($caseId), $stage])->with('info', $infoMessage);
                }
            }

            if ($data['document_type'] == 4) {
                return redirect()->route('attorney.ckanban.case', [$data['case_id'], 5])->with('info', 'Drafted Document Successfully');
            }

            if (isset($data['active_step'])) {
                $activeStep = $data['active_step'];
                $clientId = encrypt($data['client_id']);
                $clientCaseId = $request->case_id;

                if (auth()->user()->hasRole('Admin')) {
                    return redirect()->to(route('admin.client.show', [$clientId]) . '?step=' . $activeStep)->with('info', $infoMessage);
                } elseif (auth()->user()->hasRole('Case Manager')) {
                    return redirect()->to(route('casemanager.clients.show', [$clientId]) . '?step=' . $activeStep)->with('info', $infoMessage);
                } elseif (auth()->user()->hasRole('Attorney')) {
                    return redirect()->to('/attorney/kanban-details/' . $clientCaseId . '/' . $activeStep)->with('info', $infoMessage);
                } elseif (auth()->user()->hasRole('Advisor')) {
                    return redirect()->to('/advisor/case-details/' . $clientCaseId . '/' . $activeStep)->with('info', $infoMessage);
                }
            }

            return back()->with('info', $infoMessage);
        } catch (\Exception $e) {
            DB::rollBack();
            if ($data['document_type'] == 3) {
                $caseId = $data['case_id'];
                //redirect on the base of role
                if (auth()->user()->hasRole('Admin')) {


                    return redirect()->route('admin.ckanban.case', [$caseId, $stage])->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
                } elseif (auth()->user()->hasRole('Case Manager')) {

                    return redirect()->route('casemanager.ckanban.case', [$caseId, $stage])->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
                } elseif (auth()->user()->hasRole('Client')) {
                    $caseId = encrypt($caseId);
                    return redirect()->route('client.cases.show', [$caseId, $stage])->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
                }
            } else {
                return redirect()->back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
            }
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function replaceDocument(Request $request)
    {
        DB::beginTransaction();
        try {
            $admin = DocumentManager::findOrFail($request->id);

            // Validate the request
            // $validator = Validator::make($request->all(), [
            //     'file' => 'required|file|max:15360', // 15 MB limit
            // ], [
            //     'file.max' => 'The file you are attempting to upload exceeds the 15 MB size limit.',
            // ]);
            $validator = Validator::make($request->all(), [
                'file' => 'required|file',
            ]);

            if ($validator->fails()) {
                $errorMessages = $validator->messages()->first(); // Get the first validation error message
                return back()->with('error', 'Validation Error: ' . $errorMessages)->withInput();
            }

            $accessToken = getValidDropboxAccessToken();
            if (!$accessToken) {
                return response()->json(['error' => 'Dropbox authentication failed'], 401);
            }
            rebindDropboxDiskWithNewToken($accessToken);
            if ($admin->file && Storage::disk('dropbox')->exists($admin->file)) {
                Storage::disk('dropbox')->delete($admin->file);
            }
            // Store the new file on Dropbox
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = 'templates/documents/' . $fileName;

            Storage::disk('dropbox')->put($filePath, file_get_contents($file));

            // Prepare data for the new document entry
            $data = [
                'name' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
                'file_type' => $file->getClientOriginalExtension(),
                'file' => $filePath,
                'document_type' => $request->document_type,
                'added_by' => Auth::id(),
                'client_id' => $admin->client_id,
                'case_id' => $admin->case_id,
                'is_signed' => $request->is_signed ?? null,
                'gavel_document_id' => $admin->gavel_document_id
            ];

            // Create the new document record
            $newDoc = DocumentManager::create($data);

            // Delete old document entries except for the new one
            $admin->delete();
            if ($request->status == 'completed') {


                $document = GavelDocument::findOrFail($newDoc->gavel_document_id);
                $document->current_stage_status = $request->status;
                $document->update();
                $tracking = new GavelDocumentTracking();
                $tracking->stage_status = $request->status;
                $tracking->gavel_document_id = $newDoc->gavel_document_id;
                $tracking->action_user_id = Auth::id();
                $tracking->save();

                //Email Notification
                $sendNotification = new SetNotification();
                $Clientcase = ClientCase::findOrFail($document->case_id);
                $useremail = $Clientcase->client->email ?? '';
                // $useremail= 'm.jawadkhan020@gmail.com';
                $assignTo_fname = $Clientcase->client->fname ?? $Clientcase->client->full_name ?? '';
                $assignTo_lname = $Clientcase->client->lname != '' ? ' ' . $Clientcase->client->lname : '';
                $client['assignTo'] = $assignTo_fname . $assignTo_lname;
                $client['message'] = 'Your estate planning documents are complete and uploaded to your document vault in MyEstateShield.
                                      It has been our honor to partner with you on this important part of your life.
                                      Please do not hesitate to contact us for any questions or next steps.';

                $caseId = encrypt($data['case_id']);
                $client['url'] = route('client.cases.show', [$caseId, '3b']);
                $client['subject'] = 'Estate Planning Document Completed, Signed & Delivered';

                $sendNotification->TaskNotification($client, $useremail);
                $message = 'Template completed successfully.';
            } else {
                $message = 'Document Replaced Successfully.';
            }
            DB::commit();

            // return redirect()->route('attorney.ckanban.case', [$admin->case_id, $request->active_stage])
            //     ->with('info', $message);
            return back()->with('info', $message);
        } catch (\Throwable $th) {
            DB::rollBack();
            return back()->with('error', 'Something went wrong while replacing the document. Please try again.');
        }
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $document = DocumentManager::findOrFail($id);
            // Delete file from Dropbox if it exists
            if (!empty($document->file) && Storage::disk('dropbox')->exists($document->file)) {
                $accessToken = getValidDropboxAccessToken();
                if (!$accessToken) {
                    return response()->json(['error' => 'Dropbox authentication failed'], 401);
                }
                rebindDropboxDiskWithNewToken($accessToken);
                Storage::disk('dropbox')->delete($document->file);
            }

            // If document has a selected_temp_id, update the related template
            // if (!empty($document->selected_temp_id)) {
            //     DB::table('case_template_selected')
            //         ->where('id', $document->selected_temp_id)
            //         ->update(['mark_complete' => 0]);
            // }

            if ($document->is_signed == 1 && $document->document_type == 3) {
                $gavelDoc = GavelDocument::findOrFail($document->gavel_document_id);
                $gavelDoc->current_stage_status = 'legal_action';
                $gavelDoc->update();
                $gavelTracking = new GavelDocumentTracking();
                $gavelTracking->gavel_document_id = $document->gavel_document_id;
                $gavelTracking->stage_status = 'legal_action';
                $gavelTracking->action_user_id = Auth::id();
                $gavelTracking->comment = Auth::user()->name . ' Delete the completed document of this template';
                $gavelTracking->save();
            }

            // Delete the document record
            $document->delete();

            DB::commit();
            return back()->with('info', 'Document Deleted Successfully');
        } catch (\Throwable $th) {
            DB::rollBack();
            return back()->with('error', 'Something went wrong while deleting the document. Please try again.');
        }
    }
}
