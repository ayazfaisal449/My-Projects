<?php

namespace App\Http\Controllers\advisor;

use App\Http\Controllers\Controller;
use App\Models\BasicInfoCreator;
use App\Models\ClientCase;
use App\Models\DocumentManager;
use App\Models\OnboardingBasicInformation;
use App\Models\Task;
use App\Models\TrustBusinessIntrest;
use App\Models\TrustFinancialAssets;
use App\Models\TrustLifeInsurance;
use App\Models\TrustRealEstate;
use App\Models\User;
use App\Models\BasicInfoBeneficiar;
use App\Models\WhogetRealEstate;
use App\Models\WhogetBusinessInterest;
use App\Models\WhogetLifeInsurance;
use App\Models\WhogetFinancialAsset;
use App\Models\WhogetAutoMobile;
use App\Models\WhogetHouseHold;

use App\Models\TeamTrustee;
use App\Models\TeamExecutor;
use App\Models\TeamGuardian;
use App\Models\TeamHealthcareAgent;
use App\Models\TeamFinancialAgent;

use App\Models\AdvanceMedicalDirectives;

use App\Models\SpacialConsideration;
use App\Models\SpacialConsiderationDynamic;
use App\Models\CaseNote;
use App\Models\Liabilities;
use App\Models\WhoGetAccountGiftReceiver;
use App\Models\WhoGetInsuranceGiftReceiver;
use DB;
use Auth;
use Illuminate\Http\Request;

class AdvisorCasesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $casesList = ClientCase::where('advisor_id', Auth::id())->latest()->get();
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
        return view('advisor.cases.index', compact('boards','casesList'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function kanbancase($id,$stage)
    {

        $activeStage =$stage;
        // dd($activeStage);
       $clientCase = ClientCase::find($id);

       $tasks = Task::where('case_id', $id)
       ->where(function($query) {
           $query->where('assign_to', Auth::id())
               ->orWhere('assign_by', Auth::id());
       })->latest()->get();
       $clientDocuments = DocumentManager::where('client_id', $clientCase->client_id)->where('case_id',$id)->where('document_type', 3)->latest()->get();
       $docmanager = DocumentManager::where('client_id', $clientCase->client_id)->latest()->get();
       $client = User::find($clientCase->client_id);

       return view('advisor.cases.case-task',compact('clientCase','tasks','clientDocuments','activeStage','docmanager','client'));

    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $caseId = decrypt($id);
        $caseId = decrypt($id);

        $clientCase = ClientCase::find($caseId);

         $check = User::where('id', $clientCase->client_id)->value('onboarding_completed_steps');
         $client = User::where('id', $clientCase->client_id)->first();
        //  if ($check == 6) { // if value is 6  it means that client has complete his onboarding process
            # code...

        //step 1
        $basicInfo = OnboardingBasicInformation::where('user_id', $clientCase->client_id)->first();
        $checksettlor2 = BasicInfoCreator::where('basic_info_id', $basicInfo->id)->count();
        $settlorId = BasicInfoCreator::where('basic_info_id', $basicInfo->id)->pluck('id');
           //step 2
           $trustRealEstate = TrustRealEstate::where('user_id', $clientCase->client_id)->latest()->get();
           $trustBusinessIntrest = TrustBusinessIntrest::where('user_id', $clientCase->client_id)->latest()->get();
           $trustLifeInsurance = TrustLifeInsurance::where('user_id', $clientCase->client_id)->latest()->get();
           $trustFinancialAssets = TrustFinancialAssets::where('user_id', $clientCase->client_id)->latest()->get();
           //step 3
        $liabilities = Liabilities::where('user_id', $clientCase->client_id)->get();
           //step 4
           $WhogetRealEstate = WhogetRealEstate::where('trust_id', $basicInfo->id)->latest()->get();
           $WhogetBusinessInterest = WhogetBusinessInterest::where('trust_id', $basicInfo->id)->latest()->get();
           $WhogetLifeInsurance = WhogetLifeInsurance::where('trust_id', $basicInfo->id)->latest()->get();
              //new
              $whoGetInsuranceSettlor1 = WhogetLifeInsurance::where('trust_id', $basicInfo->id)
              ->where('life_insurance_receiver', '1')
              ->first();
              $whoGetInsuranceSettlor2 = WhogetLifeInsurance::where('trust_id', $basicInfo->id)
              ->where('life_insurance_receiver', '2')
              ->first();
              $InsuranceSpouseGiftSettlor1 = WhoGetInsuranceGiftReceiver::where('trust_id', $basicInfo->id)
              ->where('spouse_settlor_id', $basicInfo->creators[0]->id)
              ->first();
              if (isset($basicInfo->creators[1])) {
               $InsuranceSpouseGiftSettlor2 = WhoGetInsuranceGiftReceiver::where('trust_id', $basicInfo->id)
               ->where('spouse_settlor_id', $basicInfo->creators[1]->id)
               ->first();
           }else{
               $InsuranceSpouseGiftSettlor2 = null;
           }
           $InsuranceChildGiftSettlor1 = WhoGetInsuranceGiftReceiver::where('trust_id', $basicInfo->id)
           ->where('who_get_insurance_id', $whoGetInsuranceSettlor1?->id)->where('relationship_type','child')
           ->get();
           $InsuranceChildGiftSettlor2 = WhoGetInsuranceGiftReceiver::where('trust_id', $basicInfo->id)
           ->where('who_get_insurance_id', $whoGetInsuranceSettlor2?->id)->where('relationship_type','child')
           ->get();
           $InsuranceBeneficiaryGiftSettlor1 = WhoGetInsuranceGiftReceiver::where('trust_id', $basicInfo->id)
           ->where('who_get_insurance_id', $whoGetInsuranceSettlor1?->id)->where('relationship_type','other_beneficiary')
           ->get();
           $InsuranceBeneficiaryGiftSettlor2 = WhoGetInsuranceGiftReceiver::where('trust_id', $basicInfo->id)
           ->where('who_get_insurance_id', $whoGetInsuranceSettlor2?->id)->where('relationship_type','other_beneficiary')
           ->get();

           //accounts
           $whoGetAccounts = WhogetFinancialAsset::where('trust_id', $basicInfo->id)
           // ->where('life_insurance_receiver', '1')
           ->first();
           $AccountsSpouseGifts = WhoGetAccountGiftReceiver::where('trust_id', $basicInfo->id)
           ->where('relationship_type', 'spouse')
           ->get();
           $AccountsChildGifts = WhoGetAccountGiftReceiver::where('trust_id', $basicInfo->id)
            ->where('relationship_type','child')
           ->get();
           $AccountsBeneficiaryGifts = WhoGetInsuranceGiftReceiver::where('trust_id', $basicInfo->id)
           ->where('relationship_type','other_beneficiary')
           ->get();
              //end new
           $WhogetFinancialAsset = WhogetFinancialAsset::where('trust_id', $basicInfo->id)->latest()->get();
           $WhogetHouseHold = WhogetHouseHold::where('trust_id', $basicInfo->id)->latest()->get();
           $WhogetAutoMobile = WhogetAutoMobile::where('trust_id', $basicInfo->id)->latest()->get();
    //    dd($whogetRealEstate);
               //step 5
               $teamTrustee = TeamTrustee::where('trust_id', $basicInfo->id)->get()->toArray();
               //   dd($teamTrustee);
                //Executor  for Sattlor 1
        $teamExecutor = TeamExecutor::where('trust_id', $basicInfo->id)->where('sattlor_id', $settlorId[0])->get()->toArray();
        //Health care Agent for Sattlor 2
        if (isset($settlorId[1])) {
            $teamExecutor2 = TeamExecutor::where('trust_id', $basicInfo->id)->where('sattlor_id', $settlorId[1])->get()->toArray();
        } else {
            $teamExecutor2 = null;
        }
               $teamGuardian = TeamGuardian::where('trust_id', $basicInfo->id)->get()->toArray();
               //Health care Agent for Sattlor 1
               $teamHealthcareAgent = TeamHealthcareAgent::where('trust_id', $basicInfo->id)->where('sattlor_id', $settlorId[0])->get()->toArray();
               //Health care Agent for Sattlor 2
               if (isset($settlorId[1])) {
                   $teamHealthcareAgent2 = TeamHealthcareAgent::where('trust_id', $basicInfo->id)->where('sattlor_id', $settlorId[1])->get()->toArray();
               } else {
                   $teamHealthcareAgent2 = null;
               }

               //Financial Agent for Sattlor 1
               $teamFinancialAgent = TeamFinancialAgent::where('trust_id', $basicInfo->id)->where('sattlor_id', $settlorId[0])->get()->toArray();
               //Financial Agent for Sattlor 2
               if (isset($settlorId[1])) {
                   $teamFinancialAgent2 = TeamFinancialAgent::where('trust_id', $basicInfo->id)->where('sattlor_id', $settlorId[0])->get()->toArray();
               } else {
                   $teamFinancialAgent2 = null;
               }
               //step 6
               //sattlor 1 data
               $advancedirectives = AdvanceMedicalDirectives::where('trust_id', $basicInfo->id)->where('sattlor_id', $settlorId[0])->first();
               //sattlor 2 data
               if (isset($settlorId[1])) {
                   $advancedirectives2 = AdvanceMedicalDirectives::where('trust_id', $basicInfo->id)->where('sattlor_id', $settlorId[1])->first();
               } else {
                   $advancedirectives2 = null;
               }
               //step 7
               $consideration = SpacialConsideration::where('trust_id', $basicInfo->id)->first();
              $caseNotes = CaseNote::where(['case_id' => $caseId])->get();
            //   dd($WhogetRealEstate );

         $client = User::where('id', $clientCase->client_id)->first();
            return view('advisor.cases.case-detail', compact('check','checksettlor2','basicInfo','client','clientCase',
            'trustRealEstate','trustBusinessIntrest','trustLifeInsurance','trustFinancialAssets','liabilities',
            'whoGetInsuranceSettlor1','whoGetInsuranceSettlor2','InsuranceSpouseGiftSettlor1','InsuranceSpouseGiftSettlor2',
            'InsuranceChildGiftSettlor1','InsuranceChildGiftSettlor2','InsuranceBeneficiaryGiftSettlor1','InsuranceBeneficiaryGiftSettlor2',
            'whoGetAccounts','AccountsSpouseGifts','AccountsChildGifts','AccountsBeneficiaryGifts',
            'WhogetRealEstate','WhogetBusinessInterest','WhogetLifeInsurance','WhogetFinancialAsset','WhogetAutoMobile','WhogetHouseHold',
            'teamTrustee','teamExecutor','teamExecutor2','teamGuardian','teamHealthcareAgent','teamHealthcareAgent2','teamFinancialAgent','teamFinancialAgent2',
            'advancedirectives','advancedirectives2','consideration','caseNotes'));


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
        //
    }
}
