<?php

namespace App\Http\Controllers\casemanager;

use App\Http\Controllers\Controller;
use App\Models\CaseType;
use App\Models\ClientCase;
use App\Models\DocumentManager;
use App\Models\Notification;
use App\Models\Task;
use App\Models\Templates;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ManagerCaseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $templates = Templates::get();
        $caseTypes = CaseType::get();
        // $casesList = ClientCase::where('manager_id', Auth::id())->latest()->get(); // uncomment it when all manual cases completed and removed the below line
        $casesList = ClientCase::where('manager_id', Auth::id())->whereHas('client', function ($query) {
    $query->where('client_case_type', 'gavel');
})->latest()->get();
        $casses= $casesList;
        // Loop through the cases and add them to the respective board based on case_stage
        // Organize data into the desired structure
        $boards = [
            [
                "id" => "1",
                "title" => "Data Gathering (<span class='text-danger caseCount'>0</span>)",
                "item" => []
            ],
            [
                "id" => "2",
                "title" => "Financial Review (<span class='text-danger caseCount'>0</span>)",
                "item" => []
            ],
            [
                "id" => "3",
                "title" => "Legal Review (<span class='text-danger caseCount'>0</span>)",
                "item" => []
            ],
            // [
            //     "id" => "4",
            //     "title" => "Pending Client Action(s) (<span class='text-danger caseCount'>0</span>)",
            //     "item" => []
            // ],
            [
                "id" => "5",
                "title" => "Documents Drafted (<span class='text-danger caseCount'>0</span>)",
                "item" => []
            ],
            [
                "id" => "6",
                "title" => "Sent For Approval (<span class='text-danger caseCount'>0</span>)",
                "item" => []
            ],
            [
                "id" => "7",
                "title" => "Approved (<span class='text-danger caseCount'>0</span>)",
                "item" => []
            ],
            [
                "id" => "8",
                "title" => "Sign Documents (<span class='text-danger caseCount'>0</span>)",
                "item" => []
            ],
            [
                "id" => "9",
                "title" => "Completed (<span class='text-danger caseCount'>0</span>)",
                "item" => []
            ],
        ];

        $caseCounts = [
            "1" => 1, // Initialize count for case_stage 1
            "2" => 1, // Initialize count for case_stage 2
            "3" => 1, // Initialize count for case_stage 3
            // "4" => 1, // Initialize count for case_stage 4
            "5" => 1, // Initialize count for case_stage 5
            "6" => 1, // Initialize count for case_stage 6
            "7" => 1, // Initialize count for case_stage 7
            "8" => 1, // Initialize count for case_stage 8
            "9" => 1, // Initialize count for case_stage 9
            // Add more case_stage counts if needed...
        ];
        $imageUrl = asset('backend/assets/img/default_icon.png');
        foreach ($casses as $case) {
            $formattedDate = date('m/y', strtotime($case->created_at));
            $item = [
                "id" =>  $case->id ,
                "title" => '<p class="text mb-0"><div class="form-check mt-2"><div class="d-flex "><div class="d-flex w-75"><input class="form-check-input chk" type="checkbox" name="chk[]" style="margin-left: 15px !important;border-radius: 2.35rem !important;"><p class="mb-0" style="padding-left: 10px"><strong>' . $case->case_name . '</strong></p></div><div class="w-25"><p class="ml-auto mb-0">' . $formattedDate. '</p></div></div><div class="px-3 py-2"><img src="'.$imageUrl.'" class="borad_icon_img "></div></div></p>',
                "class" => ["border-radius-xl"]
            ];

            // Determine which board to add the case based on the case_stage
            if ($case->case_stage === "1") {
                $boards[0]['title']="Data Gathering (<span class='text-danger caseCount'>".$caseCounts["1"]++."</span>)";
                $boards[0]['item'][] = $item;
            } elseif ($case->case_stage=== "2") {
                $boards[1]['title']="Financial Review (<span class='text-danger caseCount'>".$caseCounts["2"]++."</span>)";
                $boards[1]['item'][] = $item;
            }elseif ($case->case_stage=== "3") {
                $boards[2]['title']="Legal Review (<span class='text-danger caseCount'>".$caseCounts["3"]++."</span>)";
                $boards[2]['item'][] = $item;
            }
            // elseif ($case->case_stage=== "4") {
            //     $boards[3]['title']="Pending Client Action(s)(<span class='text-danger caseCount'>".$caseCounts["4"]++."</span>)";
            //     $boards[3]['item'][] = $item;
            // }
            elseif ($case->case_stage=== "5") {
                $boards[3]['title']="Documents Drafted (<span class='text-danger caseCount'>".$caseCounts["5"]++."</span>)";
                $boards[3]['item'][] = $item;
            }elseif ($case->case_stage=== "6") {
                $boards[4]['title']="Sent For Approval (<span class='text-danger caseCount'>".$caseCounts["6"]++."</span>)";
                $boards[4]['item'][] = $item;
            }elseif ($case->case_stage=== "7") {
                $boards[5]['title']="Approved (<span class='text-danger caseCount'>".$caseCounts["7"]++."</span>)";
                $boards[5]['item'][] = $item;
            }elseif ($case->case_stage=== "8") {
                $boards[6]['title']="Sign Documents (<span class='text-danger caseCount'>".$caseCounts["8"]++."</span>)";
                $boards[6]['item'][] = $item;
            }elseif ($case->case_stage=== "9") {
                $boards[7]['title']="Completed (<span class='text-danger caseCount'>".$caseCounts["9"]++."</span>)";
                $boards[7]['item'][] = $item;
            }
            // Add more conditions for other case stages and boards if needed...
        }

        $managers = User::whereHas('roles', function ($query) {
            $query->where('name', 'Case Manager');
        })->where('status', 1)->latest()->get();
        $advisors = User::whereHas('roles', function ($query) {
            $query->where('name', 'Advisor');
        })->where('status', 1)->latest()->get();
        $attorney = User::whereHas('roles', function ($query) {
            $query->where('name', 'Attorney');
        })->where('status', 1)->latest()->get();

        $clients = User::whereHas('roles', function ($query) {
            $query->where('name', 'Client');
        })->where('onboarding_completed_steps', 6)->latest()->get(); // 6 means that client has completed his 6 steps of onboarding
        return view('case-manager.cases.index', compact('boards','clients','templates', 'caseTypes','managers','advisors','attorney','casesList'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function kanbancase($id,$stage)
    {
        $activeStage =$stage;
        // dd($id);
       $clientCase = ClientCase::find($id);
       $tasks = Task::where('case_id', $id)->get();
    //    dd($clientCase);
    $clientDocuments = DocumentManager::where('client_id', $clientCase->client_id)->where('case_id',$id)->where('document_type', 3)->get();
    $docmanager = DocumentManager::where('client_id', $clientCase->client_id)->get();
    $client = User::find($clientCase->client_id);

       return view('case-manager.cases.case-task',compact('clientCase','tasks','clientDocuments','activeStage','docmanager','client'));

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try{
            $data =$request->all();
            $client = User::findOrFail($data['client_id']);
            $data['added_by'] = Auth::id();
            $data['case_type_id'] = $client->package_id;
            DB::beginTransaction();
           $case=  ClientCase::create($data);
        //    $templateIds = $request->input('template_id');

        //    // Sync the template IDs for the client case in the bridge table
        //    $case->templates()->sync($templateIds);
            //notification store
            $receiver_ids = [
                $case->attorney_id,
                $case->client_id,
                $case->advisor_id,
            ];
            $sender_name = Auth::user()->first_name.' '.Auth::user()->last_name??'';
            foreach ($receiver_ids as $receiver_id) {
                $notification = new Notification([
                    'heading' => 'New Case',
                    'message' => $sender_name . ' Assign you new case (' . $case->case_name . ')',
                    'user_id' => Auth::id(),
                    'sender_id'=>Auth::id(),
                    'receiver_id' => $receiver_id,
                    'is_read' => 0,
                    'channel_name' => "notification",
                    'event_name' => "notificationSent",
                    'stage'=>1,
                ]);
                $case->notifications()->save($notification);
            }
           DB::commit();
           if (isset($data['active_step'])) {

            $activeStep = $data['active_step'];
            $clientId = encrypt($data['client_id']);

            return redirect()->to('/casemanager/clients/'.$clientId.'?step='.$activeStep)->with('info', 'Case Store Successfully!!');

        }else{
            return back()->with('info', 'Case Store Successfully!!');
        }
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function caseComplete($id)
    {
        try{

           $case=  ClientCase::find($id);
            $case->status =1;
            $case->save();

            return back()->with('info', 'Case Completed Successfully!!');
        } catch (\Exception $e) {
            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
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
        $clientcase = ClientCase::findOrFail($id);
        $templates = Templates::get();
        $caseTypes = CaseType::get();
        $managers = User::whereHas('roles', function ($query) {
            $query->where('name', 'Case Manager');
        })->where('status', 1)->latest()->get();
        $advisors = User::whereHas('roles', function ($query) {
            $query->where('name', 'Advisor');
        })->where('status', 1)->latest()->get();
        $attorney = User::whereHas('roles', function ($query) {
            $query->where('name', 'Attorney');
        })->where('status', 1)->latest()->get();

        $clients = User::whereHas('roles', function ($query) {
            $query->where('name', 'Client');
        })
        // ->where('onboarding_completed_steps', 6)
        ->latest()->get(); // 6 means that client has completed his 6 steps of onboarding

         return view('case-manager.cases.edit-case',compact('clientcase','clients','templates', 'caseTypes','managers','advisors','attorney'))->render();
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
        try {
            $data = $request->all();
            $data['added_by'] = Auth::id();

            // Find the record by ID
            $case = ClientCase::findOrFail($id);

            // Update the record with new data
            $case->update($data);

            // $templateIds = $request->input('template_id');

            // // Sync the template IDs for the client case in the bridge table
            // $case->templates()->sync($templateIds);

            return back()->with('info', 'Case updated successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong while updating the case');
        }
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
            // Find the record by ID
            $case = ClientCase::findOrFail($id);

            // Detach all related templates from the case
            $case->templates()->detach();

            // Delete the case
            $case->delete();

            return back()->with('info', 'Case deleted successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong while deleting the case');
        }
    }
}
