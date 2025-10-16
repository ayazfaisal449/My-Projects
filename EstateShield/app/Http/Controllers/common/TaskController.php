<?php

namespace App\Http\Controllers\common;

use App\Http\Controllers\Controller;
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
use App\Models\Templates;
use App\Models\Tooltip;
use App\Models\DocumentManager;
use App\events\SetNotification;
use App\Models\GavelDocument;
use App\Models\IpHistory;
use App\Models\Notification;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Storage;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function myTask()
    {

        $tasks = Task::where('assign_to', Auth::id())
            // ->orWhere('assign_by',Auth::id())
            ->latest()->get();
        if (auth()->user()->hasRole('Admin')) {


            $tasks = Task::latest()->get();

            return view('admin.tasks.index', compact('tasks'));
        }
        if (auth()->user()->hasRole('Case Manager')) {

            $casesIds = ClientCase::where('manager_id', Auth::id())->pluck('id');
            $tasks = Task::whereIn('case_id', $casesIds)
                ->latest()->get();

            return view('case-manager.tasks.index', compact('tasks'));
        } elseif (auth()->user()->hasRole('Attorney')) {

            return view('attorney.tasks.index', compact('tasks'));
        } elseif (auth()->user()->hasRole('Advisor')) {

            return view('advisor.tasks.index', compact('tasks'));
        } elseif (auth()->user()->hasRole('Client')) {

            return view('client.tasks.index', compact('tasks'));
        } else {
            return back()->with('error' . 'Don`t have access');
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        try {
            DB::beginTransaction();
            $data = $request->all();
            $caseId = $data['case_id'];
            $stage = $data['task_stage'];
            $task = Task::create($data);
            // dd($caseId);
            //Email Notification
            $sendNotification = new SetNotification();
            $useremail = $task->assignTo->email ?? '';
            // $useremail= 'm.jawadkhan020@gmail.com';
            $assignTo_fname = $task->assignTo->fname ?? $task->assignTo->full_name ?? '';
            $assignTo_lname = $task->assignTo->lname != '' ? ' ' . $task->assignTo->lname : '';
            $client['assignTo'] = $assignTo_fname . $assignTo_lname;
            $assignBy_fname = $task->assignBy->fname ?? $task->assignBy->full_name ?? '';
            $assignBy_lname = $task->assignBy->lname ?? '';
            $client['assignBy'] = $assignBy_fname . ' ' . $assignBy_lname;
            $client['message'] = 'has assigned a task to you regarding your estate plan. Please log into
            MyEstateShield and complete the task at your earliest convenience.';

            if ($task->assignTo->hasRole('Client')) {
                $caseId = encrypt($caseId);
                $client['url'] = route('client.cases.show', [$caseId, $stage]);
            } elseif ($task->assignTo->hasRole('Case Manager')) {

                $client['url'] = route('casemanager.ckanban.case', [$caseId, $stage]);
            } elseif ($task->assignTo->hasRole('Attorney')) {
                $client['url'] = route('attorney.ckanban.case', [$caseId, $stage]);
            } elseif ($task->assignTo->hasRole('Advisor')) {

                $client['url'] = route('advisor.ckanban.case', [$caseId, $stage]);
            } else {

                $client['url'] = route('login');
            }

            $client['subject'] = 'Assign task';
            $sendNotification->TaskNotification($client, $useremail);

            //notification store
            $notification = new Notification([
                'heading' => 'new task',
                'message' => $client['assignBy'] . ' has assigned a task to you regarding your estate plan',
                'user_id' => Auth::id(),
                'sender_id' => Auth::id(),
                'is_read' => 0,
                'channel_name' => "notification",
                'event_name' => "notificationSent",
                'receiver_id' => $task->assign_to,
                'stage' => $stage,
            ]);

            $task->notifications()->save($notification);
            DB::commit();
            if (auth()->user()->hasRole('Admin')) {
                $caseId = $data['case_id'];
                return redirect()->route('admin.ckanban.case', [$caseId, $stage])->with('info', 'Task Add Successfully!!');
            } elseif (auth()->user()->hasRole('Attorney')) {
                $caseId = $data['case_id'];
                return redirect()->route('attorney.ckanban.case', [$caseId, $stage])->with('info', 'Task Add Successfully!!');
            } elseif (auth()->user()->hasRole('Client')) {
                $caseId = $data['case_id'];
                $caseId = encrypt($caseId);
                return redirect()->route('client.cases.show', [$caseId, $stage])->with('info', 'Task Add Successfully!!');
            } elseif (auth()->user()->hasRole('Case Manager')) {
                $caseId = $data['case_id'];

                return redirect()->route('casemanager.ckanban.case', [$caseId, $stage])->with('info', 'Task Add Successfully!!');
            } elseif (auth()->user()->hasRole('Advisor')) {
                $caseId = $data['case_id'];

                return redirect()->route('advisor.ckanban.case', [$caseId, $stage])->with('info', 'Task Add Successfully!!');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {

        try {
            DB::beginTransaction();
            $data = $request->all();
            $admin = Task::find($request->id);
            $admin->update($data);

            $caseId = $admin->case_id;
            $stage = $admin->task_stage;

            //Email Notification
            $sendNotification = new SetNotification();
            $useremail = $admin->assignTo->email ?? '';
            //  $useremail= 'm.jawadkhan020@gmail.com';
            $assignTo_fname = $admin->assignTo->fname ?? $admin->assignTo->full_name ?? '';
            $assignTo_lname = $admin->assignTo->lname != '' ? ' ' . $admin->assignTo->lname : '';
            $client['assignTo'] = $assignTo_fname . $assignTo_lname;

            $assignBy_fname = $admin->assignBy->fname ?? $admin->assignBy->full_name ?? '';
            $assignBy_lname = $admin->assignBy->lname ?? '';
            $client['assignBy'] = $assignBy_fname . ' ' . $assignBy_lname;
            $client['message'] = 'has assigned a task to you. Please log into MyEstateShield and complete
             the task at your earliest convenience.';
            $client['subject'] = 'Re-Assign task';
            if ($admin->assignTo->hasRole('Client')) {
                $caseId = encrypt($caseId);
                $client['url'] = route('client.cases.show', [$caseId, $stage]);
            } elseif ($admin->assignTo->hasRole('Case Manager')) {

                $client['url'] = route('casemanager.ckanban.case', [$caseId, $stage]);
            } elseif ($admin->assignTo->hasRole('Attorney')) {
                $client['url'] = route('attorney.ckanban.case', [$caseId, $stage]);
            } elseif ($admin->assignTo->hasRole('Advisor')) {

                $client['url'] = route('advisor.ckanban.case', [$caseId, $stage]);
            } else {

                $client['url'] = route('login');
            }
            $sendNotification->TaskNotification($client, $useremail);

            DB::commit();
            if (auth()->user()->hasRole('Admin')) {
                $caseId = $admin->case_id;

                return redirect()->route('admin.ckanban.case', [$caseId, $stage])->with('info', 'Task updated Successfully!!');
            } elseif (auth()->user()->hasRole('Attorney')) {
                $caseId = $admin->case_id;

                return redirect()->route('attorney.ckanban.case', [$caseId, $stage])->with('info', 'Task updated Successfully!!');
            } elseif (auth()->user()->hasRole('Client')) {
                $caseId = $admin->case_id;
                $caseId = encrypt($caseId);
                return redirect()->route('client.cases.show', [$caseId, $stage])->with('info', 'Task updated Successfully!!');
            } elseif (auth()->user()->hasRole('Case Manager')) {
                $caseId = $admin->case_id;

                return redirect()->route('casemanager.ckanban.case', [$caseId, $stage])->with('info', 'Task updated Successfully!!');
            } elseif (auth()->user()->hasRole('Advisor')) {
                $caseId = $admin->case_id;

                return redirect()->route('advisor.ckanban.case', [$caseId, $stage])->with('info', 'Task updated Successfully!!');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
    }

    public function commentstore(Request $request)
    {
        //  dd($request->all());
        $this->validate($request, [
            'message' => ['required_without:file', 'nullable', 'string', 'max:255'],
            'file' => 'required_without:message',
            'task_id' => 'required',
            'case_id' => 'required',
        ]);
        try {
            DB::beginTransaction();
            $data = $request->except('_token');
            $data['posted_by'] = Auth::id();

            if ($request->hasFile('file')) {
                $doc_data['task_id'] = $data['task_id'];
                $doc_data['case_id'] = $data['case_id'];
                $doc_data['posted_by'] = $data['posted_by'];
                $doc_data['stage'] = $data['stage'] ?? null;
                $doc_data['name'] = ($request->file)->getClientOriginalName();
                $doc_data['name'] = pathinfo($doc_data['name'], PATHINFO_FILENAME);
                $doc_data['type'] = ($request->file)->getClientOriginalExtension();
                $file = Storage::disk('public')->put('cases/' . $data['case_id'] . '/documents/', $request->file);
                $file = basename($file);
                $doc_data['file'] = '/cases/' . $data['case_id'] . '/documents/' . $file;
                $doc_id = Documents::create($doc_data)->id;
                $data['document_id'] = $doc_id;
            }
            $individualConversation = TaskComment::create($data);

            // dd($individualConversation->id);

            DB::commit();
            return response()->json('success');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', __('header.something_went_wrong'));
        }
    }

    public function show($id)
    {
        $individual_messages = TaskComment::with('user', 'document')
            // ->where('posted_by', Auth::user()->id)
            ->where('task_id', $id)
            // ->where('receiver_id', Auth::user()->id)
            ->orderBy('id', 'asc')
            ->get();
        return response()->json($individual_messages);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

        $task = Task::with('taskComment')->find($id);
        $clientCase = ClientCase::with('templates')->where('id', $task->case_id)->first();
        if (Auth::user()->hasRole('Admin')) {

            $data = view('admin.cases.edit-task', compact('task', 'clientCase'))->render();
        } elseif (Auth::user()->hasRole('Client')) {

            $data = view('client.dashboard.edit-task', compact('task', 'clientCase'))->render();
        } else {
            $data = view('case-manager.cases.edit-task', compact('task', 'clientCase'))->render();
        }

        return response()->json($data, 200);
    }

    public function attorneyTask($id)
    {

        $task = Task::with('taskComment')->find($id);
        $clientCase = ClientCase::where('id', $task->case_id)->first();
        // $taskComment = TaskComment::with('user', 'document')->where('task_id', $id)->orderBy('id', 'asc')
        // ->get();
        // dd($clientCase);
        $data = view('attorney.cases.edit-task', compact('task', 'clientCase'))->render();

        return response()->json($data, 200);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function clientTemplate($id, $caseId)
    {

        $tempId = decrypt($id);
        $clientcase = ClientCase::findOrFail($caseId);
        $temps = DB::table('case_template_selected')->where('template_id', $tempId)->where('case_id', $caseId)->first();
        return view('common.view-template', compact('temps', 'clientcase'));
    }


    function attorneyTemplateAccept($id)
    {

        try {

            $temp = DB::table('case_template_selected')->where('id', $id)->first();

            $chektask = Task::where('case_id', $temp->case_id)->where('status', 'pending')->count();
            if ($chektask > 0) {
                $stage = 3; // current active step
                return redirect()->route('attorney.ckanban.case', [$temp->case_id, $stage])->with('warning', 'You Cannot Complete Templete , Because ' . $chektask . ' tasks is/are  pending ');
            }
            DB::table('case_template_selected')
                ->where('id', $id)
                ->update(['is_attroney_approved' => 1, 'is_approval_send' => 0, 'updated_at' => now()]);

            $stage = 5; // current active step

            return redirect()->route('attorney.ckanban.case', [$temp->case_id, $stage])->with('info', 'Template successfully Approved');
            // dd($temp);
        } catch (\Throwable $th) {

            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
    }
    function attorneyTemplateReject($id)
    {
        try {
            $stage = 3; // current active step
            DB::table('case_template_selected')
                ->where('id', $id)
                ->update(['is_attroney_approved' => 2, 'is_client_approved' => 0, 'is_approval_send' => 0, 'updated_at' => now()]);
            $temp = DB::table('case_template_selected')->where('id', $id)->first();

            return redirect()->route('attorney.ckanban.case', [$temp->case_id, $stage])->with('info', 'Template successfully rejected');
            // dd($temp);
        } catch (\Throwable $th) {

            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
    }

    function attorneyTemplateByPass($id)
    {

        try {

            $temp = DB::table('case_template_selected')->where('id', $id)->first();
            $Clientcase = ClientCase::findOrFail($temp->case_id);

            DB::table('case_template_selected')
                ->where('id', $id)
                ->update(['attorney_bypass_approval' => 1, 'updated_at' => now()]);

            $stage = 7; // current active step

            // $sendNotification = new SetNotification();
            // $useremail= $Clientcase->client->email??'';
            // // $useremail= 'm.jawadkhan020@gmail.com';
            // $assignTo_fname = $Clientcase->client->fname ?? $Clientcase->client->full_name ?? '';
            // $assignTo_lname = $Clientcase->client->lname != '' ? ' '.$Clientcase->client->lname : '';
            // $client['assignTo'] = $assignTo_fname.$assignTo_lname;
            // // $client['assignBy'] = $assignBy_fname.' '.$assignBy_lname;
            // $client['message'] = 'Your attorney has moved the recently sent template to the next stage (approved) due to a delay in your response.';

            // $caseId = encrypt($temp->case_id);
            // $client['url'] = route('client.cases.show',[$caseId,$stage]);
            // $client['subject'] = 'Template Approval confirmed';

            // $sendNotification->TaskNotification($client ,$useremail);
            // //notification store
            // $notification = new Notification([
            //     'heading' => 'Template Approval Bypassed',
            //     'message' => ' Your attorney has continue the template recently sent you for approval  to next stage (approved).',
            //     'user_id' => Auth::id(),
            //     'sender_id' => Auth::id(),
            //     'is_read'=>0,
            //     'channel_name'=>"notification" ,
            //     'event_name'=>"notificationSent",
            //     'receiver_id' => $Clientcase->client_id,
            //     'stage'=> $stage,
            // ]);
            // $Clientcase->notifications()->save($notification);

            return redirect()->route('attorney.ckanban.case', [$temp->case_id, $stage])->with('info', 'Template successfully bypass');
            // dd($temp);
        } catch (\Throwable $th) {

            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
    }
    function attorneyPdfReject($id)
    {
        try {
            $stage = 3; // current active step
            DB::beginTransaction();
            $data =  DocumentManager::findOrFail($id);
            DB::table('case_template_selected')
                ->where('id', $data->selected_temp_id)
                ->update(['is_attroney_approved' => 2, 'is_client_approved' => 0, 'is_approval_send' => 0, 'is_pdfgenerate' => 0, 'updated_at' => now()]);
            $temp = DB::table('case_template_selected')->where('id', $data->selected_temp_id)->first();
            $data->delete();
            DB::commit();
            return redirect()->route('attorney.ckanban.case', [$temp->case_id, $stage])->with('info', 'Pdf Template successfully rejected');
            // dd($temp);
        } catch (\Throwable $th) {
            DB::rollBack();

            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
    }

    function makrComplete($id)
    {
        try {
            $task = Task::findOrFail($id); // Ensure the task exists
            $caseId = $task->case_id;
            $stage = $task->task_stage;

            $message = "";
            $type  = '';
            if ($task->status == 'completed') {
                $task->update(['status' => 'pending']);
                $message = 'Task is Re-Assign Successfully!!';
                $type = 'info';
            }

            //     if (Auth::user()->hasRole('Admin') !='Admin') {


            //     if ($task->assign_by != Auth::user()->id && $task->assign_to != Auth::user()->id) {

            //         $message ='You Cannot Complete this Task!!';
            //         $type='warning';
            //     }
            // }
            else {
                $task->update(['status' => 'completed']);
                $message = 'Task is Completed Successfully!!';
                $type = 'info';
            }
            //redirect on the base of role
            if (auth()->user()->hasRole('Admin')) {

                return redirect()->route('admin.ckanban.case', [$caseId, $stage])->with($type, $message);
            } elseif (auth()->user()->hasRole('Attorney')) {

                return redirect()->route('attorney.ckanban.case', [$caseId, 5])->with($type, $message);
            } elseif (auth()->user()->hasRole('Client')) {
                $caseId = encrypt($caseId);
                return redirect()->route('client.cases.show', [$caseId, $stage])->with($type, $message);
            } elseif (auth()->user()->hasRole('Case Manager')) {

                return redirect()->route('casemanager.ckanban.case', [$caseId, $stage])->with($type, $message);
            } elseif (auth()->user()->hasRole('Advisor')) {

                return redirect()->route('advisor.ckanban.case', [$caseId, $stage])->with($type, $message);
            }
        } catch (\Throwable $th) {
            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
            // return response()->json(['success' => false, 'error' => 'Something went wrong']);
        }
    }

    // function sendForApproval($id,$status) {

    //     try {
    //         DB::beginTransaction();
    //       $stage = '';
    //         $temp = DB::table('case_template_selected')->where('id',$id)->first();
    //         //  dd($temp);
    //         DB::table('case_template_selected')
    //         ->where('id', $id)
    //         ->update(['is_approval_send' => $status,'is_client_approved' => 0, 'updated_at' => now()]);
    //         if ($status ==1) {
    //             $stage = 6;

    //             $message ='Template successfully send to client for approval';

    //                //Email Notification
    //         $Clientcase = ClientCase::findOrFail($temp->case_id);
    //         $template = Templates::where('id',$temp->template_id)->value('title');

    //         $sendNotification = new SetNotification();
    //         $useremail= $Clientcase->client->email??'';
    //         // $useremail= 'm.jawadkhan020@gmail.com';
    //         $assignTo_fname = $Clientcase->client->fname ?? $Clientcase->client->full_name ?? '';
    //         $assignTo_lname = $Clientcase->client->lname != '' ? ' '.$Clientcase->client->lname : '';
    //         $client['assignTo'] = $assignTo_fname.$assignTo_lname;
    //         // $client['assignBy'] = $assignBy_fname.' '.$assignBy_lname;
    //         $client['message'] = 'Your attorney has sent an estate planning document for your review and approval. Please
    //         log into MyEstateShield and review the document at your earliest convenience.';

    //         $caseId = encrypt($temp->case_id);
    //         $client['url'] = route('client.cases.show',[$caseId,$stage]);
    //         $client['subject'] = 'Template Approval';

    //         $sendNotification->TaskNotification($client ,$useremail);
    //         //notification store
    //         $notification = new Notification([
    //             'heading' => 'Template Approval',
    //             'message' => ' Your attorney has sent an estate planning document for your review and approval',
    //             'user_id' => Auth::id(),
    //             'sender_id' => Auth::id(),
    //             'is_read'=>0,
    //             'channel_name'=>"notification" ,
    //             'event_name'=>"notificationSent",
    //             'receiver_id' => $Clientcase->client_id,
    //             'stage'=> $stage,
    //         ]);
    //         $Clientcase->notifications()->save($notification);

    //         }else{
    //             $stage = 3;
    //             $message ='Template rejected by attorney and send back to legal review stage';
    //         }
    //         DB::commit();
    //        return redirect()->route('attorney.ckanban.case',[$temp->case_id,$stage])->with('info', $message);

    // } catch (\Throwable $th) {
    //     DB::rollBack();
    //     return back()->with('error','Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
    // }
    // }

    // }

    // function clientTemplateApprove($id,$status) {

    //     try {
    //         DB::beginTransaction();
    //         $stage = 7;
    //         DB::table('case_template_selected')
    //         ->where('id', $id)
    //         ->update(['is_client_approved' => $status, 'updated_at' => now()]);
    //         $temp = DB::table('case_template_selected')->where('id',$id)->first();

    //         $Clientcase = ClientCase::findOrFail($temp->case_id);
    //         $template = Templates::where('id',$temp->template_id)->value('title');

    //         if ($status ==1) {


    //             $message ='Template successfully Approved By Client';
    //            $email_message = 'A client has accepted the template. Please log into MyEstateShield and generate
    //                              the PDF for distribution and electronic signature.';
    //            $email_subject = 'Template Approved';

    //         }else{

    //             $message ='Template rejected by Client and send back to Document drafted review stage';
    //             $email_message = 'A client has rejected a template. Please log into MyEstateShield, correct the
    //             document and resend it to the client for approval at your earliest convenience.';
    //             $email_subject = 'Template Rejected';
    //         }


    //         //Email Notification
    //         $sendNotification = new SetNotification();
    //         $useremail= $Clientcase->attorney->email??'';
    //         // $useremail= 'm.jawadkhan020@gmail.com';
    //         $assignTo_name = $Clientcase->attorney->full_name ?? '';
    //         $client['assignTo'] = $assignTo_name??'';
    //         // $client['assignBy'] = $assignBy_fname.' '.$assignBy_lname;
    //         $client['message'] = $email_message;
    //         $client['url'] = route('attorney.ckanban.case',[$temp->case_id,7]);
    //         $client['subject'] = $email_subject;
    //         $sendNotification->TaskNotification($client ,$useremail);
    //          //notification store
    //          $notification = new Notification([
    //             'heading' => 'Template approved',
    //             'message' => $message,
    //             'user_id' => Auth::id(),
    //             'sender_id' => Auth::id(),
    //             'is_read'=>0,
    //             'channel_name'=>"notification" ,
    //             'event_name'=>"notificationSent",
    //             'receiver_id' => $Clientcase->attorney_id,
    //             'stage'=> 7,
    //         ]);
    //         $Clientcase->notifications()->save($notification);
    //         DB::commit();
    //         $caseId =encrypt($temp->case_id);
    //        return redirect()->route('client.cases.show',[$caseId,$stage])->with('info', $message);
    //     // dd($temp);
    // } catch (\Throwable $th) {
    //     DB::rollBack();
    //     return back()->with('error','Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
    // }
    // }

    // function clientTemplateReject(Request $request) {

    //     try {

    //         $stage = 6;
    //         $id = $request->id;
    //         $status= 2;
    //         DB::table('case_template_selected')
    //         ->where('id', $id)
    //         ->update(['is_client_approved' => $status, 'updated_at' => now(),'client_reject_reason' => $request->client_reason??'']);
    //         $temp = DB::table('case_template_selected')->where('id',$id)->first();
    //       //create Task
    //          $task = new Task();
    //          $task->title ='Reject Template';
    //          $task->case_id =$request->case_id;
    //          $task->assign_by =Auth::id();
    //          $task->assign_to =$request->assign_to;
    //          $task->description =$request->client_reason;
    //          $task->task_stage =4;
    //          $task->save();

    //         $Clientcase = ClientCase::findOrFail($temp->case_id);
    //         $template = Templates::where('id',$temp->template_id)->value('title');

    //         if ($status ==1) {


    //             $message ='Template successfully Approved By Client';
    //            $email_message = 'A client has accepted the template. Please log into MyEstateShield and generate
    //            the PDF for distribution and electronic signature.';
    //            $email_subject = 'Template Approved';


    //         }else{

    //             $message ='Template rejected by Client and send back to Document drafted review stage';
    //             $email_message = 'A client has rejected a template. Please log into MyEstateShield, correct the
    //             document and resend it to the client for approval at your earliest convenience.';
    //             $email_subject = 'Template Rejected';
    //         }


    //         //Email Notification
    //         $sendNotification = new SetNotification();
    //         $useremail= $Clientcase->attorney->email??'';
    //         // $useremail= 'm.jawadkhan020@gmail.com';
    //         $assignTo_name = $Clientcase->attorney->full_name ?? '';
    //         $client['assignTo'] = $assignTo_name??'';
    //         // $client['assignBy'] = $assignBy_fname.' '.$assignBy_lname;
    //         $client['message'] = $email_message;
    //         $client['url'] = route('attorney.ckanban.case',[$temp->case_id,7]);
    //         $client['subject'] = $email_subject;
    //         $sendNotification->TaskNotification($client ,$useremail);

    //         //notification store
    //         $notification = new Notification([
    //             'heading' => 'Template approved',
    //             'message' => $message,
    //             'user_id' => Auth::id(),
    //             'sender_id' => Auth::id(),
    //             'is_read'=>0,
    //             'channel_name'=>"notification" ,
    //             'event_name'=>"notificationSent",
    //             'receiver_id' => $Clientcase->attorney_id,
    //             'stage'=> 7,
    //         ]);
    //         $Clientcase->notifications()->save($notification);

    //         $caseId =encrypt($temp->case_id);
    //        return redirect()->route('client.cases.show',[$caseId,$stage])->with('info', $message);
    //     // dd($temp);
    // } catch (\Throwable $th) {

    //     return back()->with('error','Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
    // }
    // }

    // function markComplete($id) {

    //     try {

    //     $stage = 1;
    //         DB::table('case_template_selected')
    //         ->where('id', $id)
    //         ->update(['mark_complete' => 1, 'updated_at' => now()]);
    //         $temp = DB::table('case_template_selected')->where('id',$id)->first();

    //     return redirect()->route('attorney.ckanban.case',[$temp->case_id,$stage])->with('info','Template successfully mark as completed');
    //     // dd($temp);
    // } catch (\Throwable $th) {

    //     return back()->with('error','Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
    // }
    // }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

        try {

            $task = Task::find($id);
            $caseId = $task->case_id;
            $stage = $task->task_stage;
            $task->delete();
            //redirect on the base of role
            if (auth()->user()->hasRole('Admin')) {

                return redirect()->route('admin.ckanban.case', [$caseId, $stage])->with('info', 'Task Deleted Successfully!!');
            } elseif (auth()->user()->hasRole('Attorney')) {

                return redirect()->route('attorney.ckanban.case', [$caseId, $stage])->with('info', 'Task Deleted Successfully!!');
            } elseif (auth()->user()->hasRole('Client')) {
                $caseId = encrypt($caseId);
                return redirect()->route('client.cases.show', [$caseId, $stage])->with('info', 'Task Deleted Successfully!!');
            } elseif (auth()->user()->hasRole('Case Manager')) {

                return redirect()->route('casemanager.ckanban.case', [$caseId, $stage])->with('info', 'Task Deleted Successfully!!');
            } elseif (auth()->user()->hasRole('Advisor')) {

                return redirect()->route('advisor.ckanban.case', [$caseId, $stage])->with('info', 'Task Deleted Successfully!!');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
    }
    /**
     * Update srage the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function caseStageUpdate(Request $request)
    {
        try {
            $taskId = $request->input('taskId');
            $newStage = $request->input('newStage');
            ClientCase::where('id', $taskId)->update(['case_stage' => $newStage]);

            // Return a response, if needed
            return response()->json(['info' => 'Status updated successfully']);
        } catch (\Throwable $th) {

            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
    }

    public function editTemplate(Request $request, $id, $caseId)
    {
        try {


            $tempId = decrypt($id);
            $temps = DB::table('case_template_selected')->select('id', 'details')->where('template_id', $tempId)->where('case_id', $caseId)->first();
            if (Auth::user()->hasRole('Attorney')) {

                return view('attorney.cases.edit-template', compact('temps'));
            } elseif (Auth::user()->hasRole('Client')) {

                return view('client.dashboard.edit-template', compact('temps'));
            } elseif (Auth::user()->hasRole('Admin')) {

                return view('admin.cases.edit-template', compact('temps'));
            } elseif (Auth::user()->hasRole('Case Manager')) {

                return view('case-manager.cases.edit-template', compact('temps'));
            } elseif (Auth::user()->hasRole('Advisor')) {

                return view('advisor.cases.edit-template', compact('temps'));
            }
        } catch (\Throwable $th) {

            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
    }
    public function updateTemplate(Request $request, $id,)
    {
        try {



            DB::table('case_template_selected')->where('id', $id)->update(['details' => $request->details]);
            $temp = DB::table('case_template_selected')->where('id', $id)->value('case_id');

            if (Auth::user()->hasRole('Attorney')) {

                return redirect()->route('attorney.ckanban.case', $temp)->with('info', 'Template Updated Successfully');
            } elseif (Auth::user()->hasRole('Client')) {

                return redirect()->route('client.cases.show', encrypt($temp))->with('info', 'Template Updated Successfully');
            } elseif (Auth::user()->hasRole('Admin')) {

                return back()->with('info', 'Template Updated Successfully');
            } elseif (Auth::user()->hasRole('Case Manager')) {

                return back()->with('info', 'Template Updated Successfully');
            } elseif (Auth::user()->hasRole('Advisor')) {

                return back()->with('info', 'Template Updated Successfully');
            }
        } catch (\Throwable $th) {

            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
    }

    public function tooltips()
    {
        $data = Tooltip::latest()->get();
        return view('admin.tooltips.index', compact('data'));
    }

    public function tooltipStore(Request $request)
    {
        $data = $request->all();
        Tooltip::create($data);
        return back()->with('info', 'Tooltip Successfully store');
    }
    public function tooltipEdit($id)
    {
        $tooltip = Tooltip::find($id);
        return view('admin.tooltips.modal', compact('tooltip'));
    }

    public function tooltipUpdate(Request $request)
    {
        $data = $request->all();
        $tooltip = Tooltip::find($request->id);
        $tooltip->update($data);
        return back()->with('info', 'Tooltip Successfully updated');
    }

    public function tooltipview($id)
    {
        $tooltip = Tooltip::find($id);
        return view('admin.client.onboarding_steps.tooltipmodal', compact('tooltip'));
    }

    public function selectedTemplate(Request $request, $id)
    {
        try {
            // $temps = DB::table('case_template_selected')
            // ->join('templates', 'case_template_selected.template_id', '=', 'templates.id')
            // ->where('case_template_selected.case_id', $id)
            // ->where('case_template_selected.is_pdfgenerate', 1)
            // ->where('case_template_selected.mark_complete', 0)
            // ->pluck('templates.title', 'case_template_selected.id');

            if ($request->filled('type') && $request->type === 'filter') {
                $temps = GavelDocument::with('gavelDocument')
                    ->where('case_id', $id)
                    ->where('current_stage_status', 'completed')
                    ->latest()
                    ->get()
                    ->filter(fn($doc) => $doc->gavelDocument) // ensure relation exists
                    ->pluck('name', 'gavelDocument.id');
            } else {
                $temps = GavelDocument::with('gavelDocument')
                    ->where('case_id', $id)
                    ->where('current_stage_status', 'approved')
                    ->latest()
                    ->get()
                    ->filter(fn($doc) => $doc->gavelDocument) // ensure relation exists
                    ->pluck('name', 'gavelDocument.id');
            }

            return response()->json($temps);
        } catch (Exception $e) {
            return back()->with('flash_error', 'Not Found');
        }
    }

    public function TemplateAjaxFilter(Request $request)
    {
        try {

            $query = DocumentManager::query();
            if ($request->caseId) {
                $query->where('case_id', $request->caseId);
            }
            if ($request->tempId) {
                $query->where('id', $request->tempId);
            }
            $clientDocuments = $query->where('is_signed', 1)->where('document_type', 3)->get();
            return view('common.vault_partial', compact('clientDocuments'))->render();
        } catch (Exception $e) {
            return back()->with('flash_error', 'Not Found');
        }
    }
    public function completedTemplateAjaxFilter(Request $request)
    {
        $request->validate([
            'case_id' => 'required|integer|exists:client_cases,id',
            'sort' => 'nullable|in:asc,latest,oldest',
            'sortByDate' => 'nullable|date',
            'query' => 'nullable|string|max:255',
        ]);

        $query = GavelDocument::query();

        $query->where('case_id', $request->case_id);

        if ($request->filled('query')) {

            $query->where('name', 'like', '%' . trim($request->input('query')) . '%');
            //  dd($query);
        }

        if ($request->filled('sortByDate')) {
            $query->whereDate('updated_at', $request->sortByDate);
        }

        // Sorting logic
        if ($request->sort === 'asc') {
            $query->orderBy('name', 'asc');
        } elseif ($request->sort === 'latest') {
            $query->orderBy('updated_at', 'desc');
        } elseif ($request->sort === 'oldest') {
            $query->orderBy('updated_at', 'asc');
        }

        $clientDocuments = $query->where('current_stage_status', 'completed')->with('gavelDocument')->get();

        $html = view('common.completed-document-filter', compact('clientDocuments'))->render();

        return response()->json(['success' => true, 'html' => $html]);
    }
    public function readNotification(Request $request)
    {
        Notification::where('receiver_id', Auth::id())->update(['is_read' => 1]);
        return response()->json('success');
    }


    public function ipHistoryDelete($id)
    {
        try {
            $ipHistory = IpHistory::findOrFail($id);
            $ipHistory->delete();
            return back()->with('info', 'IP History Successfully deleted');
        } catch (\Throwable $th) {
            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
    }
}
