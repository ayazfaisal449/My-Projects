<?php

namespace App\Http\Controllers\attorney;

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

use App\Models\CaseType;
use App\Models\Templates;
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
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AttorneyCasesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $casesList = ClientCase::where('attorney_id', Auth::id())->latest()->get();  // uncomment it when all manual cases completed and removed the below line
        $casesList = ClientCase::where('attorney_id', Auth::id())
           ->whereHas('client', function ($query) {
                $query->where('client_case_type', 'gavel');
            })->latest()->get();
        $casses = $casesList;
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
                "id" =>  $case->id,
                "title" => '<p class="text mb-0"><div class="form-check mt-2"><div class="d-flex "><div class="d-flex w-75"><input class="form-check-input chk" type="checkbox" name="chk[]" style="margin-left: 15px !important;border-radius: 2.35rem !important;"><p class="mb-0" style="padding-left: 10px"><strong>' . $case->case_name . '</strong></p></div><div class="w-25"><p class="ml-auto mb-0">' . $formattedDate . '</p></div></div><div class="px-3 py-2"><img src="' . $imageUrl . '" class="borad_icon_img "></div></div></p>',
                "class" => ["border-radius-xl"]
            ];

            // Determine which board to add the case based on the case_stage
            if ($case->case_stage === "1") {
                $boards[0]['title'] = "Data Gathering (<span class='text-danger caseCount'>" . $caseCounts["1"]++ . "</span>)";
                $boards[0]['item'][] = $item;
            } elseif ($case->case_stage === "2") {
                $boards[1]['title'] = "Financial Review (<span class='text-danger caseCount'>" . $caseCounts["2"]++ . "</span>)";
                $boards[1]['item'][] = $item;
            } elseif ($case->case_stage === "3") {
                $boards[2]['title'] = "Legal Review (<span class='text-danger caseCount'>" . $caseCounts["3"]++ . "</span>)";
                $boards[2]['item'][] = $item;
            }
            // elseif ($case->case_stage=== "4") {
            //     $boards[3]['title']="Pending Client Action(s)(<span class='text-danger caseCount'>".$caseCounts["4"]++."</span>)";
            //     $boards[3]['item'][] = $item;
            // }
            elseif ($case->case_stage === "5") {
                $boards[3]['title'] = "Documents Drafted (<span class='text-danger caseCount'>" . $caseCounts["5"]++ . "</span>)";
                $boards[3]['item'][] = $item;
            } elseif ($case->case_stage === "6") {
                $boards[4]['title'] = "Sent For Approval (<span class='text-danger caseCount'>" . $caseCounts["6"]++ . "</span>)";
                $boards[4]['item'][] = $item;
            } elseif ($case->case_stage === "7") {
                $boards[5]['title'] = "Approved (<span class='text-danger caseCount'>" . $caseCounts["7"]++ . "</span>)";
                $boards[5]['item'][] = $item;
            } elseif ($case->case_stage === "8") {
                $boards[6]['title'] = "Sign Documents (<span class='text-danger caseCount'>" . $caseCounts["8"]++ . "</span>)";
                $boards[6]['item'][] = $item;
            } elseif ($case->case_stage === "9") {
                $boards[7]['title'] = "Completed (<span class='text-danger caseCount'>" . $caseCounts["9"]++ . "</span>)";
                $boards[7]['item'][] = $item;
            }
            // Add more conditions for other case stages and boards if needed...
        }
        return view('attorney.cases.index', compact('boards', 'casesList'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function kanbancase($id, $stage)
    {

        // dd($id);
        $activeStage = $stage;
        $clientCase = ClientCase::find($id);

        $tasks = Task::where('case_id', $id)
            ->where(function ($query) {
                $query->where('assign_to', Auth::id())
                    ->orWhere('assign_by', Auth::id());
            })->latest()->get();
        $clientDocuments = DocumentManager::where('client_id', $clientCase->client_id)->where('case_id', $id)->where('document_type', 3)->latest()->get();
        $docmanager = DocumentManager::where('client_id', $clientCase->client_id)->latest()->get();
        $client = User::find($clientCase->client_id);

        return view('attorney.cases.case-task', compact('clientCase', 'tasks', 'clientDocuments', 'docmanager', 'activeStage', 'client'));
    }
    function TemplateGenerate($id)
    {

        try {
            DB::beginTransaction();
            $pro = null;
            $caseId  = $id;
            $stage  = 3;
            $clientCaseData = ClientCase::where('id', $caseId)->first();

            $clientId = $clientCaseData->client_id;
            $onboardbacis = OnboardingBasicInformation::where('user_id', $clientId)->first();

            $tempIds = DB::table('case_template_selected')->where('case_id', $id)->pluck('template_id');

            foreach ($tempIds as  $tempId) {
                $temps = DB::table('case_template_selected')->where('template_id', $tempId)->where('case_id', $caseId)->first();

                // dd($teamGardian);
                if ($tempId == 1) {

                    $businessAssets = TrustBusinessIntrest::where('trust_id', $onboardbacis->id)->get();
                    $businessAssetsWhoGet = WhogetBusinessInterest::where('trust_id', $onboardbacis->id)->whereNotNull('business_intrest_id')->get();
                    $financialAssets = TrustFinancialAssets::where('trust_id', $onboardbacis->id)->get();

                    $lifeInsuranceAssetsSettlor1 = TrustLifeInsurance::where('trust_id', $onboardbacis->id)
                    ->whereIn('insurance_entity_owns', ['1', 'both'])
                    ->get();
                    $whoGetInsuranceSettlor1 = WhogetLifeInsurance::where('trust_id', $onboardbacis->id)
                    ->where('life_insurance_receiver', '1')
                    ->first();
                    $InsuranceSpouseGiftSettlor1 = WhoGetInsuranceGiftReceiver::where('trust_id', $onboardbacis->id)
                    ->where('spouse_settlor_id', $onboardbacis->creators[0]->id)
                    ->first();
                    $InsuranceChildGiftSettlor1 = WhoGetInsuranceGiftReceiver::where('trust_id', $onboardbacis->id)
                    ->where('who_get_insurance_id', $whoGetInsuranceSettlor1->id)->where('relationship_type','child')
                    ->get();

                    $InsuranceBeneficiaryGiftSettlor1 = WhoGetInsuranceGiftReceiver::where('trust_id', $onboardbacis->id)
                    ->where('who_get_insurance_id', $whoGetInsuranceSettlor1->id)->where('relationship_type','other_beneficiary')
                    ->get();

                    //settlor 2
                    $lifeInsuranceAssetsSettlor2 = TrustLifeInsurance::where('trust_id', $onboardbacis->id)
                    ->whereIn('insurance_entity_owns', ['2', 'both'])->get();
                    $whoGetInsuranceSettlor2 = WhogetLifeInsurance::where('trust_id', $onboardbacis->id)
                    ->where('life_insurance_receiver', '2')
                    ->first();
                    if (isset($onboardbacis->creators[1])) {
                        $InsuranceSpouseGiftSettlor2 = WhoGetInsuranceGiftReceiver::where('trust_id', $onboardbacis->id)
                        ->where('spouse_settlor_id', $onboardbacis->creators[1]->id)
                        ->first();
                    }
                    $InsuranceChildGiftSettlor2 = WhoGetInsuranceGiftReceiver::where('trust_id', $onboardbacis->id)
                     ->where('who_get_insurance_id', $whoGetInsuranceSettlor2->id)->where('relationship_type','child')
                    ->get();
                    $InsuranceBeneficiaryGiftSettlor2 = WhoGetInsuranceGiftReceiver::where('trust_id', $onboardbacis->id)
                     ->where('who_get_insurance_id', $whoGetInsuranceSettlor2->id)->where('relationship_type','other_beneficiary')
                    ->get();

                    //accounts data

                    $FinancialAccountsAsset = TrustFinancialAssets::where('trust_id', $onboardbacis->id)
                    // ->whereIn('insurance_entity_owns', ['1', 'both'])
                    ->get();
                    $whoGetAccounts = WhogetFinancialAsset::where('trust_id', $onboardbacis->id)
                    // ->where('life_insurance_receiver', '1')
                    ->first();
                    // dd($whoGetAccounts);
                    $AccountsSpouseGifts = WhoGetAccountGiftReceiver::where('trust_id', $onboardbacis->id)
                    ->where('relationship_type', 'spouse')
                    ->get();
                    $AccountsChildGifts = WhoGetAccountGiftReceiver::where('trust_id', $onboardbacis->id)
                     ->where('relationship_type','child')
                    ->get();
                    $AccountsBeneficiaryGifts = WhoGetInsuranceGiftReceiver::where('trust_id', $onboardbacis->id)
                    ->where('relationship_type','other_beneficiary')
                    ->get();

                    $realEstateAssets = TrustRealEstate::where('trust_id', $onboardbacis->id)->get();
                    $realEstateWhoGet = WhogetRealEstate::where('trust_id', $onboardbacis->id)->whereNotNull('realestate_id')->get();
                    $houseHold = WhogetHouseHold::where('trust_id', $onboardbacis->id)->get();
                    $autoMobile = WhogetAutoMobile::where('trust_id', $onboardbacis->id)->get();
                    $successors = TeamTrustee::select('trusrtee_name', 'trusrtee_address', 'trusrtee_backup')->where('trust_id', $onboardbacis->id)->get();
                    // dd($successor);

                    $pro = view('client.dashboard.templates-samples.revocable', compact(
                        'temps',
                        'caseId',
                        'onboardbacis',
                        'businessAssets',
                        'businessAssetsWhoGet',
                        'financialAssets',
                        'lifeInsuranceAssetsSettlor1',
                        'lifeInsuranceAssetsSettlor2',
                        'whoGetInsuranceSettlor1',
                        'whoGetInsuranceSettlor2',
                        'InsuranceSpouseGiftSettlor1',
                        'InsuranceSpouseGiftSettlor2',
                        'InsuranceChildGiftSettlor1',
                        'InsuranceChildGiftSettlor2',
                        'InsuranceBeneficiaryGiftSettlor1',
                        'InsuranceBeneficiaryGiftSettlor2',
                        'FinancialAccountsAsset',
                        'whoGetAccounts',
                        'AccountsSpouseGifts',
                        'AccountsChildGifts',
                        'AccountsBeneficiaryGifts',
                        'realEstateAssets',
                        'realEstateWhoGet',
                        'successors',
                        'houseHold',
                        'autoMobile',
                        'clientCaseData'
                    ))->render();
                    DB::table('case_template_selected')->where('case_id', $id)->where('template_id', $tempId)
                        ->update(['is_temp_generate' => 1, 'details' => $pro, 'updated_at' => now()]);
                } elseif ($tempId == 2) {

                    // for tempid = 2
                    $teamExecutor = TeamExecutor::select('id', 'sattlor_id', 'executor_name', 'executor_backup')->where('trust_id', $onboardbacis->id)->get()->toArray();
                    //    dd($teamExecutor);
                    $teamGardian  = TeamGuardian::select('id', 'guardian_name', 'guardian_backup')->where('trust_id', $onboardbacis->id)->get()->toArray();

                    $pro = view('client.dashboard.templates-samples.lastwill', compact('temps', 'caseId', 'onboardbacis', 'teamExecutor', 'teamGardian', 'clientCaseData'))->render();

                    DB::table('case_template_selected')->where('case_id', $id)->where('template_id', $tempId)
                        ->update(['is_temp_generate' => 1, 'details' => $pro, 'updated_at' => now()]);
                } elseif ($tempId == 3) {
                    $businessTrustAssets = TrustBusinessIntrest::where('trust_id', $onboardbacis->id)->where('business_asset_type', 1)->get(); // 1 trust asset , 2 non-trust asset
                    $financialTrustAssets = TrustFinancialAssets::where('trust_id', $onboardbacis->id)->where('financial_asset_type', 1)->get();
                    $lifeInsuranceTrustAssets = TrustLifeInsurance::where('trust_id', $onboardbacis->id)->where('lifeinsurance_asset_type', 1)->get();
                    $realEstateTrustAssets = TrustRealEstate::where('trust_id', $onboardbacis->id)->where('realestate_asset_type', 1)->get();
                    //dd($onboardbacis);
                    $pro = view('client.dashboard.templates-samples.trust', compact(
                        'temps',
                        'caseId',
                        'onboardbacis',
                        'businessTrustAssets',
                        'financialTrustAssets',
                        'lifeInsuranceTrustAssets',
                        'realEstateTrustAssets'
                    ))->render();

                    DB::table('case_template_selected')->where('case_id', $id)->where('template_id', $tempId)
                        ->update(['is_temp_generate' => 1, 'details' => $pro, 'updated_at' => now()]);
                } elseif ($tempId == 4) {
                    $businessTrustAssets = TrustBusinessIntrest::where('trust_id', $onboardbacis->id)->where('business_asset_type', 2)->get(); // 1 trust asset , 2 non-trust asset
                    $lifeInsuranceTrustAssets = TrustLifeInsurance::where('trust_id', $onboardbacis->id)->where('lifeinsurance_asset_type', 2)->get();
                    $realEstateTrustAssets = TrustRealEstate::where('trust_id', $onboardbacis->id)->where('realestate_asset_type', 2)->get();
                    $financialTrustAssets = TrustFinancialAssets::where('trust_id', $onboardbacis->id)->where('financial_asset_type', 2)->get();

                    $pro = view('client.dashboard.templates-samples.nontrust', compact('temps', 'caseId', 'onboardbacis', 'realEstateTrustAssets', 'businessTrustAssets', 'lifeInsuranceTrustAssets', 'financialTrustAssets'))->render();

                    DB::table('case_template_selected')->where('case_id', $id)->where('template_id', $tempId)
                        ->update(['is_temp_generate' => 1, 'details' => $pro, 'updated_at' => now()]);
                } elseif ($tempId == 5) {

                    $houseHold1 = WhogetHouseHold::where('trust_id', $onboardbacis->id)->where(function ($q) {
                        $q->where('household_owner', 1)->orWhere('household_owner', 'both');
                    })
                        ->get();
                    $houseHold2 = WhogetHouseHold::where('trust_id', $onboardbacis->id)->where(function ($q) {
                        $q->where('household_owner', 2)->orWhere('household_owner', 'both');
                    })
                        ->get();

                    $autoMobile1 = WhogetAutoMobile::where('trust_id', $onboardbacis->id)->where(function ($q) {
                        $q->where('automobile_owner', 1)->orWhere('automobile_owner', 'both');
                    })
                        ->get();
                    $autoMobile2 = WhogetAutoMobile::where('trust_id', $onboardbacis->id)->where(function ($q) {
                        $q->where('automobile_owner', 2)->orWhere('automobile_owner', 'both');
                    })->get();

                    $pro = view('client.dashboard.templates-samples.assignment', compact('temps', 'caseId', 'onboardbacis', 'houseHold1', 'houseHold2', 'autoMobile1', 'autoMobile2'))->render();

                    DB::table('case_template_selected')->where('case_id', $id)->where('template_id', $tempId)
                        ->update(['is_temp_generate' => 1, 'details' => $pro, 'updated_at' => now()]);
                } elseif ($tempId == 6) {

                    $financialAgent1s1 = TeamFinancialAgent::select('id', 'financial_agent_name', 'financial_agent_address')->where('sattlor_id', $onboardbacis->creators[0]->id)
                        ->where('financial_agent_backup', 'primary')->where('user_id', $clientId)->where('trust_id', $onboardbacis->id)->first();

                    $financialAgent2s1 = TeamFinancialAgent::select('id', 'financial_agent_name', 'financial_agent_address')->where('sattlor_id', $onboardbacis->creators[0]->id)
                        ->where('financial_agent_backup', 'backup1')->where('user_id', $clientId)->where('trust_id', $onboardbacis->id)->first();

                    if (isset($onboardbacis->creators[1])) {
                        $financialAgent1s2 = TeamFinancialAgent::select('id', 'financial_agent_name', 'financial_agent_address')->where('sattlor_id', $onboardbacis->creators[1]->id)
                            ->where('financial_agent_backup', 'primary')->where('user_id', $clientId)->where('trust_id', $onboardbacis->id)->first();

                        $financialAgent2s2 = TeamFinancialAgent::select('id', 'financial_agent_name', 'financial_agent_address')->where('sattlor_id', $onboardbacis->creators[1]->id)
                            ->where('financial_agent_backup', 'backup1')->where('user_id', $clientId)->where('trust_id', $onboardbacis->id)->first();
                    } else {
                        $financialAgent1s2 = null;
                        $financialAgent2s2 = null;
                    }


                    $pro = view('client.dashboard.templates-samples.durablepower', compact('temps', 'caseId', 'onboardbacis', 'financialAgent1s1', 'financialAgent2s1', 'financialAgent1s2', 'financialAgent2s2'))->render();

                    DB::table('case_template_selected')->where('case_id', $id)->where('template_id', $tempId)
                        ->update(['is_temp_generate' => 1, 'details' => $pro, 'updated_at' => now()]);
                } elseif ($tempId == 7) {

                    $healthcareAgent1s1 = TeamHealthcareAgent::where('sattlor_id', $onboardbacis->creators[0]->id)->where('healthcare_agent_backup', 'primary')->where('user_id', $clientId)->where('trust_id', $onboardbacis->id)->first();
                    $healthcareAgent2s1 = TeamHealthcareAgent::where('sattlor_id', $onboardbacis->creators[0]->id)->where('healthcare_agent_backup', 'backup1')->where('user_id', $clientId)->where('trust_id', $onboardbacis->id)->first();
                    if (isset($onboardbacis->creators[1])) {
                        $healthcareAgent1s2 = TeamHealthcareAgent::where('sattlor_id', $onboardbacis->creators[1]->id)->where('healthcare_agent_backup', 'primary')->where('user_id', $clientId)->where('trust_id', $onboardbacis->id)->first();
                        $healthcareAgent2s2 = TeamHealthcareAgent::where('sattlor_id', $onboardbacis->creators[1]->id)->where('healthcare_agent_backup', 'backup1')->where('user_id', $clientId)->where('trust_id', $onboardbacis->id)->first();
                    } else {
                        $healthcareAgent1s2 = null;
                        $healthcareAgent2s2 = null;
                    }
                    $advanceDirectives = AdvanceMedicalDirectives::where('trust_id', $onboardbacis->id)->where('sattlor_id', $onboardbacis->creators[0]->id)->first();

                    //sattlor 2 data
                    if (isset($onboardbacis->creators[1])) {
                        $advanceDirectives2 = AdvanceMedicalDirectives::where('trust_id', $onboardbacis->id)->where('sattlor_id', $onboardbacis->creators[1]->id)->first();
                    } else {
                        $advanceDirectives2 = null;
                    }


                    $pro = view('client.dashboard.templates-samples.advancedire', compact('temps', 'caseId', 'onboardbacis', 'healthcareAgent1s1', 'healthcareAgent2s1', 'healthcareAgent1s2', 'healthcareAgent2s2', 'advanceDirectives', 'advanceDirectives2'))->render();

                    DB::table('case_template_selected')->where('case_id', $id)->where('template_id', $tempId)
                        ->update(['is_temp_generate' => 1, 'details' => $pro, 'updated_at' => now()]);
                } elseif ($tempId == 8) {

                    $pro = view('client.dashboard.templates-samples.instuction', compact('temps', 'caseId', 'onboardbacis'))->render();

                    DB::table('case_template_selected')->where('case_id', $id)->where('template_id', $tempId)
                        ->update(['is_temp_generate' => 1, 'details' => $pro, 'updated_at' => now()]);
                } elseif ($tempId == 9) {

                    $pro = view('client.dashboard.templates-samples.conflict-of-intrest', compact('temps', 'caseId', 'onboardbacis', 'clientCaseData'))->render();

                    DB::table('case_template_selected')->where('case_id', $id)->where('template_id', $tempId)
                        ->update(['is_temp_generate' => 1, 'details' => $pro, 'updated_at' => now()]);
                } elseif ($tempId == 10) {

                    $pro = view('client.dashboard.templates-samples.receipt-acknowledgement', compact('temps', 'caseId', 'onboardbacis'))->render();

                    DB::table('case_template_selected')->where('case_id', $id)->where('template_id', $tempId)
                        ->update(['is_temp_generate' => 1, 'details' => $pro, 'updated_at' => now()]);
                } elseif ($tempId == 11) {

                    // for tempid = 2
                    $teamExecutor = TeamExecutor::select('id', 'sattlor_id', 'executor_name', 'executor_address', 'executor_backup')->where('trust_id', $onboardbacis->id)->get()->toArray();
                    //    dd($teamExecutor);
                    $teamGardian  = TeamGuardian::select('id', 'guardian_name', 'guardian_address', 'guardian_backup')->where('trust_id', $onboardbacis->id)->get()->toArray();

                    //creator 1
                    $houseHold = WhogetHouseHold::where('trust_id', $onboardbacis->id)->where(function ($q) {
                        $q->where('household_owner', 1)->orWhere('household_owner', 'both');
                    })
                        ->get();
                    $autoMobile = WhogetAutoMobile::where('trust_id', $onboardbacis->id)->where(function ($q) {
                        $q->where('automobile_owner', 1)->orWhere('automobile_owner', 'both');
                    })
                        ->get();
                    $businessAssets = TrustBusinessIntrest::where('trust_id', $onboardbacis->id)->where(function ($q) {
                        $q->where('business_entity_owns', 1)->orWhere('business_entity_owns', 'both');
                    })
                        ->get();
                    $financialAssets = TrustFinancialAssets::where('trust_id', $onboardbacis->id)->where(function ($q) {
                        $q->where('financial_entity_owns', 1)->orWhere('financial_entity_owns', 'both');
                    })
                        ->get();
                    $lifeInsuranceAssets = TrustLifeInsurance::where('trust_id', $onboardbacis->id)->where(function ($q) {
                        $q->where('insurance_entity_owns', 1)->orWhere('insurance_entity_owns', 'both');
                    })
                        ->get();
                    $realEstateAssets = TrustRealEstate::where('trust_id', $onboardbacis->id)->where(function ($q) {
                        $q->where('realestate_entity_owned', 1)->orWhere('realestate_entity_owned', 'both');
                    })
                        ->get();
                    //creator 2
                    $houseHold2 = WhogetHouseHold::where('trust_id', $onboardbacis->id)->where(function ($q) {
                        $q->where('household_owner', 2)->orWhere('household_owner', 'both');
                    })
                        ->get();
                    $autoMobile2 = WhogetAutoMobile::where('trust_id', $onboardbacis->id)->where(function ($q) {
                        $q->where('automobile_owner', 2)->orWhere('automobile_owner', 'both');
                    })
                        ->get();
                    $businessAssets2 = TrustBusinessIntrest::where('trust_id', $onboardbacis->id)->where(function ($q) {
                        $q->where('business_entity_owns', 2)->orWhere('business_entity_owns', 'both');
                    })
                        ->get();
                    $financialAssets2 = TrustFinancialAssets::where('trust_id', $onboardbacis->id)->where(function ($q) {
                        $q->where('financial_entity_owns', 2)->orWhere('financial_entity_owns', 'both');
                    })
                        ->get();
                    $lifeInsuranceAssets2 = TrustLifeInsurance::where('trust_id', $onboardbacis->id)->where(function ($q) {
                        $q->where('insurance_entity_owns', 2)->orWhere('insurance_entity_owns', 'both');
                    })
                        ->get();
                    $realEstateAssets2 = TrustRealEstate::where('trust_id', $onboardbacis->id)->where(function ($q) {
                        $q->where('realestate_entity_owned', 2)->orWhere('realestate_entity_owned', 'both');
                    })
                        ->get();

                    $pro = view('client.dashboard.templates-samples.lastwill-latest', compact(
                        'temps',
                        'caseId',
                        'onboardbacis',
                        'teamExecutor',
                        'teamGardian',
                        'clientCaseData',
                        'houseHold',
                        'autoMobile',
                        'realEstateAssets',
                        'businessAssets',
                        'lifeInsuranceAssets',
                        'financialAssets',
                        'houseHold2',
                        'autoMobile2',
                        'realEstateAssets2',
                        'businessAssets2',
                        'lifeInsuranceAssets2',
                        'financialAssets2'
                    ))->render();

                    DB::table('case_template_selected')->where('case_id', $id)->where('template_id', $tempId)
                        ->update(['is_temp_generate' => 1, 'details' => $pro, 'updated_at' => now()]);
                }elseif ($tempId == 12) {

                    $primarySuccessor = TeamTrustee::where('trusrtee_backup','primary')->where('trust_id', $onboardbacis->id)->first();
                    $secondarySuccessor = TeamTrustee::where('trusrtee_backup','backup1')->where('trust_id', $onboardbacis->id)->first();

                    $pro = view('client.dashboard.templates-samples.certification_of_trust', compact('temps', 'caseId', 'onboardbacis','primarySuccessor','secondarySuccessor'))->render();

                    DB::table('case_template_selected')->where('case_id', $id)->where('template_id', $tempId)
                        ->update(['is_temp_generate' => 1, 'details' => $pro, 'updated_at' => now()]);

                        }
                }

            DB::commit();

            return redirect()->route('attorney.ckanban.case', [$id, $stage])->with('info', 'Template successfully Generated');
            // dd($temp);
        } catch (\Throwable $th) {
            DB::rollBack();

            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
    }

    function TemplateRegenerate($id, $caseId)
    {

        try {
            DB::beginTransaction();


            $pro = null;
            $tempId = decrypt($id);
            $stage  = 5;
            $clientId = ClientCase::where('id', $caseId)->value('client_id');
            $onboardbacis = OnboardingBasicInformation::where('user_id', $clientId)->first();
            $temps = DB::table('case_template_selected')->where('template_id', $tempId)->where('case_id', $caseId)->first();
            // dd($temps);
            // dd($teamGardian);
            if ($tempId == 1) {
                $businessAssets = TrustBusinessIntrest::where('trust_id', $onboardbacis->id)->get();
                $businessAssetsWhoGet = WhogetBusinessInterest::where('trust_id', $onboardbacis->id)->whereNotNull('business_intrest_id')->get();
                $financialAssets = TrustFinancialAssets::where('trust_id', $onboardbacis->id)->get();

                $lifeInsuranceAssetsSettlor1 = TrustLifeInsurance::where('trust_id', $onboardbacis->id)
                ->whereIn('insurance_entity_owns', ['1', 'both'])
                ->get();
                $whoGetInsuranceSettlor1 = WhogetLifeInsurance::where('trust_id', $onboardbacis->id)
                ->where('life_insurance_receiver', '1')
                ->first();
                $InsuranceSpouseGiftSettlor1 = WhoGetInsuranceGiftReceiver::where('trust_id', $onboardbacis->id)
                ->where('spouse_settlor_id', $onboardbacis->creators[0]->id)
                ->first();
                $InsuranceChildGiftSettlor1 = WhoGetInsuranceGiftReceiver::where('trust_id', $onboardbacis->id)
                ->whereIn('relative_settlor', ['1','both'])->where('relationship_type','child')
                ->get();
                $InsuranceBeneficiaryGiftSettlor1 = WhoGetInsuranceGiftReceiver::where('trust_id', $onboardbacis->id)
                ->whereIn('relative_settlor', ['1','both'])->where('relationship_type','other_beneficiary')
                ->get();
                //settlor 2
                $lifeInsuranceAssetsSettlor2 = TrustLifeInsurance::where('trust_id', $onboardbacis->id)
                ->whereIn('insurance_entity_owns', ['2', 'both'])->get();
                $whoGetInsuranceSettlor2 = WhogetLifeInsurance::where('trust_id', $onboardbacis->id)
                ->where('life_insurance_receiver', '2')
                ->first();
                if (isset($onboardbacis->creators[1])) {
                    $InsuranceSpouseGiftSettlor2 = WhoGetInsuranceGiftReceiver::where('trust_id', $onboardbacis->id)
                    ->where('spouse_settlor_id', $onboardbacis->creators[1]->id)
                    ->first();
                }
                $InsuranceChildGiftSettlor2 = WhoGetInsuranceGiftReceiver::where('trust_id', $onboardbacis->id)
                ->whereIn('relative_settlor', ['2','both'])->where('relationship_type','child')
                ->get();
                $InsuranceBeneficiaryGiftSettlor2 = WhoGetInsuranceGiftReceiver::where('trust_id', $onboardbacis->id)
                ->whereIn('relative_settlor', ['2','both'])->where('relationship_type','other_beneficiary')
                ->get();

                //accounts data

                $FinancialAccountsAsset = TrustFinancialAssets::where('trust_id', $onboardbacis->id)
                // ->whereIn('insurance_entity_owns', ['1', 'both'])
                ->get();
                $whoGetAccounts = WhogetFinancialAsset::where('trust_id', $onboardbacis->id)
                // ->where('life_insurance_receiver', '1')
                ->first();
                // dd($whoGetAccounts);
                $AccountsSpouseGifts = WhoGetAccountGiftReceiver::where('trust_id', $onboardbacis->id)
                ->where('relationship_type', 'spouse')
                ->get();
                $AccountsChildGifts = WhoGetAccountGiftReceiver::where('trust_id', $onboardbacis->id)
                 ->where('relationship_type','child')
                ->get();
                $AccountsBeneficiaryGifts = WhoGetInsuranceGiftReceiver::where('trust_id', $onboardbacis->id)
                ->where('relationship_type','other_beneficiary')
                ->get();

                $realEstateAssets = TrustRealEstate::where('trust_id', $onboardbacis->id)->get();
                $realEstateWhoGet = WhogetRealEstate::where('trust_id', $onboardbacis->id)->whereNotNull('realestate_id')->get();
                $houseHold = WhogetHouseHold::where('trust_id', $onboardbacis->id)->get();
                $autoMobile = WhogetAutoMobile::where('trust_id', $onboardbacis->id)->get();
                $successors = TeamTrustee::select('trusrtee_name', 'trusrtee_address', 'trusrtee_backup')->where('trust_id', $onboardbacis->id)->get();
                // dd($successor);

                $pro = view('client.dashboard.templates-samples.revocable', compact(
                    'temps',
                    'caseId',
                    'onboardbacis',
                    'businessAssets',
                    'businessAssetsWhoGet',
                    'financialAssets',
                    'lifeInsuranceAssetsSettlor1',
                    'lifeInsuranceAssetsSettlor2',
                    'whoGetInsuranceSettlor1',
                    'whoGetInsuranceSettlor2',
                    'InsuranceSpouseGiftSettlor1',
                    'InsuranceSpouseGiftSettlor2',
                    'InsuranceChildGiftSettlor1',
                    'InsuranceChildGiftSettlor2',
                    'InsuranceBeneficiaryGiftSettlor1',
                    'InsuranceBeneficiaryGiftSettlor2',
                    'FinancialAccountsAsset',
                    'whoGetAccounts',
                    'AccountsSpouseGifts',
                    'AccountsChildGifts',
                    'AccountsBeneficiaryGifts',
                    'realEstateAssets',
                    'realEstateWhoGet',
                    'successors',
                    'houseHold',
                    'autoMobile',
                    'clientCaseData'
                ))->render();

                DB::table('case_template_selected')->where('case_id', $caseId)->where('template_id', $tempId)
                    ->update(['is_temp_generate' => 1, 'details' => $pro, 'updated_at' => now()]);
            } elseif ($tempId == 2) {

                // for tempid = 2
                $teamExecutor = TeamExecutor::select('id', 'sattlor_id', 'executor_name', 'executor_backup')->where('trust_id', $onboardbacis->id)->get()->toArray();
                //    dd($teamExecutor);
                $teamGardian  = TeamGuardian::select('id', 'guardian_name', 'guardian_backup')->where('trust_id', $onboardbacis->id)->get()->toArray();

                $pro = view('client.dashboard.templates-samples.lastwill', compact('temps', 'caseId', 'onboardbacis', 'teamExecutor', 'teamGardian'))->render();

                DB::table('case_template_selected')->where('case_id', $caseId)->where('template_id', $tempId)
                    ->update(['is_temp_generate' => 1, 'details' => $pro, 'updated_at' => now()]);
            } elseif ($tempId == 3) {
                $businessTrustAssets = TrustBusinessIntrest::where('trust_id', $onboardbacis->id)->where('business_asset_type', 1)->get(); // 1 trust asset , 2 non-trust asset
                $financialTrustAssets = TrustFinancialAssets::where('trust_id', $onboardbacis->id)->where('financial_asset_type', 1)->get();
                $lifeInsuranceTrustAssets = TrustLifeInsurance::where('trust_id', $onboardbacis->id)->where('lifeinsurance_asset_type', 1)->get();
                $realEstateTrustAssets = TrustRealEstate::where('trust_id', $onboardbacis->id)->where('realestate_asset_type', 1)->get();
                //dd($onboardbacis);
                $pro = view('client.dashboard.templates-samples.trust', compact(
                    'temps',
                    'caseId',
                    'onboardbacis',
                    'businessTrustAssets',
                    'financialTrustAssets',
                    'lifeInsuranceTrustAssets',
                    'realEstateTrustAssets'
                ))->render();

                DB::table('case_template_selected')->where('case_id', $caseId)->where('template_id', $tempId)
                    ->update(['is_temp_generate' => 1, 'details' => $pro, 'updated_at' => now()]);
            } elseif ($tempId == 4) {
                $businessTrustAssets = TrustBusinessIntrest::where('trust_id', $onboardbacis->id)->where('business_asset_type', 2)->get(); // 1 trust asset , 2 non-trust asset
                $lifeInsuranceTrustAssets = TrustLifeInsurance::where('trust_id', $onboardbacis->id)->where('lifeinsurance_asset_type', 2)->get();
                $realEstateTrustAssets = TrustRealEstate::where('trust_id', $onboardbacis->id)->where('realestate_asset_type', 2)->get();
                $financialTrustAssets = TrustFinancialAssets::where('trust_id', $onboardbacis->id)->where('financial_asset_type', 2)->get();

                $pro = view('client.dashboard.templates-samples.nontrust', compact('temps', 'caseId', 'onboardbacis', 'realEstateTrustAssets', 'businessTrustAssets', 'lifeInsuranceTrustAssets', 'financialTrustAssets'))->render();

                DB::table('case_template_selected')->where('case_id', $caseId)->where('template_id', $tempId)
                    ->update(['is_temp_generate' => 1, 'details' => $pro, 'updated_at' => now()]);
            } elseif ($tempId == 5) {

                $houseHold1 = WhogetHouseHold::where('trust_id', $onboardbacis->id)->where(function ($q) {
                    $q->where('household_owner', 1)->orWhere('household_owner', 'both');
                })
                    ->get();
                $houseHold2 = WhogetHouseHold::where('trust_id', $onboardbacis->id)->where(function ($q) {
                    $q->where('household_owner', 2)->orWhere('household_owner', 'both');
                })
                    ->get();

                $autoMobile1 = WhogetAutoMobile::where('trust_id', $onboardbacis->id)->where(function ($q) {
                    $q->where('automobile_owner', 1)->orWhere('automobile_owner', 'both');
                })
                    ->get();
                $autoMobile2 = WhogetAutoMobile::where('trust_id', $onboardbacis->id)->where(function ($q) {
                    $q->where('automobile_owner', 2)->orWhere('automobile_owner', 'both');
                })->get();

                $pro = view('client.dashboard.templates-samples.assignment', compact('temps', 'caseId', 'onboardbacis', 'houseHold1', 'houseHold2', 'autoMobile1', 'autoMobile2'))->render();

                DB::table('case_template_selected')->where('case_id', $caseId)->where('template_id', $tempId)
                    ->update(['is_temp_generate' => 1, 'details' => $pro, 'updated_at' => now()]);
            } elseif ($tempId == 6) {

                $financialAgent1s1 = TeamFinancialAgent::select('id', 'financial_agent_name', 'financial_agent_address')->where('sattlor_id', $onboardbacis->creators[0]->id)
                    ->where('financial_agent_backup', 'primary')->where('user_id', $clientId)->where('trust_id', $onboardbacis->id)->first();

                $financialAgent2s1 = TeamFinancialAgent::select('id', 'financial_agent_name', 'financial_agent_address')->where('sattlor_id', $onboardbacis->creators[0]->id)
                    ->where('financial_agent_backup', 'backup1')->where('user_id', $clientId)->where('trust_id', $onboardbacis->id)->first();

                if (isset($onboardbacis->creators[1])) {
                    $financialAgent1s2 = TeamFinancialAgent::select('id', 'financial_agent_name', 'financial_agent_address')->where('sattlor_id', $onboardbacis->creators[1]->id)
                        ->where('financial_agent_backup', 'primary')->where('user_id', $clientId)->where('trust_id', $onboardbacis->id)->first();

                    $financialAgent2s2 = TeamFinancialAgent::select('id', 'financial_agent_name', 'financial_agent_address')->where('sattlor_id', $onboardbacis->creators[1]->id)
                        ->where('financial_agent_backup', 'backup1')->where('user_id', $clientId)->where('trust_id', $onboardbacis->id)->first();
                } else {
                    $financialAgent1s2 = null;
                    $financialAgent2s2 = null;
                }


                $pro = view('client.dashboard.templates-samples.durablepower', compact('temps', 'caseId', 'onboardbacis', 'financialAgent1s1', 'financialAgent2s1', 'financialAgent1s2', 'financialAgent2s2'))->render();

                DB::table('case_template_selected')->where('case_id', $caseId)->where('template_id', $tempId)
                    ->update(['is_temp_generate' => 1, 'details' => $pro, 'updated_at' => now()]);
            } elseif ($tempId == 7) {

                $healthcareAgent1s1 = TeamHealthcareAgent::where('sattlor_id', $onboardbacis->creators[0]->id)->where('healthcare_agent_backup', 'primary')->where('user_id', $clientId)->where('trust_id', $onboardbacis->id)->first();
                $healthcareAgent2s1 = TeamHealthcareAgent::where('sattlor_id', $onboardbacis->creators[0]->id)->where('healthcare_agent_backup', 'backup1')->where('user_id', $clientId)->where('trust_id', $onboardbacis->id)->first();
                if (isset($onboardbacis->creators[1])) {
                    $healthcareAgent1s2 = TeamHealthcareAgent::where('sattlor_id', $onboardbacis->creators[1]->id)->where('healthcare_agent_backup', 'primary')->where('user_id', $clientId)->where('trust_id', $onboardbacis->id)->first();
                    $healthcareAgent2s2 = TeamHealthcareAgent::where('sattlor_id', $onboardbacis->creators[1]->id)->where('healthcare_agent_backup', 'backup1')->where('user_id', $clientId)->where('trust_id', $onboardbacis->id)->first();
                } else {
                    $healthcareAgent1s2 = null;
                    $healthcareAgent2s2 = null;
                }
                $advanceDirectives = AdvanceMedicalDirectives::where('trust_id', $onboardbacis->id)->where('sattlor_id', $onboardbacis->creators[0]->id)->first();

                //sattlor 2 data
                if (isset($onboardbacis->creators[1])) {
                    $advanceDirectives2 = AdvanceMedicalDirectives::where('trust_id', $onboardbacis->id)->where('sattlor_id', $onboardbacis->creators[1]->id)->first();
                } else {
                    $advanceDirectives2 = null;
                }


                $pro = view('client.dashboard.templates-samples.advancedire', compact('temps', 'caseId', 'onboardbacis', 'healthcareAgent1s1', 'healthcareAgent2s1', 'healthcareAgent1s2', 'healthcareAgent2s2', 'advanceDirectives', 'advanceDirectives2'))->render();

                DB::table('case_template_selected')->where('case_id', $caseId)->where('template_id', $tempId)
                    ->update(['is_temp_generate' => 1, 'details' => $pro, 'updated_at' => now()]);
            } elseif ($tempId == 8) {

                $pro = view('client.dashboard.templates-samples.instuction', compact('temps', 'caseId', 'onboardbacis'))->render();

                DB::table('case_template_selected')->where('case_id', $caseId)->where('template_id', $tempId)
                    ->update(['is_temp_generate' => 1, 'details' => $pro, 'updated_at' => now()]);
            } elseif ($tempId == 9) {

                $pro = view('client.dashboard.templates-samples.conflict-of-intrest', compact('temps', 'caseId', 'onboardbacis', 'clientCaseData'))->render();

                DB::table('case_template_selected')->where('case_id', $id)->where('template_id', $tempId)
                    ->update(['is_temp_generate' => 1, 'details' => $pro, 'updated_at' => now()]);
            } elseif ($tempId == 10) {

                $pro = view('client.dashboard.templates-samples.receipt-acknowledgement', compact('temps', 'caseId', 'onboardbacis'))->render();

                DB::table('case_template_selected')->where('case_id', $id)->where('template_id', $tempId)
                    ->update(['is_temp_generate' => 1, 'details' => $pro, 'updated_at' => now()]);
            } elseif ($tempId == 11) {

                // for tempid = 2
                $teamExecutor = TeamExecutor::select('id', 'sattlor_id', 'executor_name', 'executor_address', 'executor_backup')->where('trust_id', $onboardbacis->id)->get()->toArray();
                //    dd($teamExecutor);
                $teamGardian  = TeamGuardian::select('id', 'guardian_name', 'guardian_address', 'guardian_backup')->where('trust_id', $onboardbacis->id)->get()->toArray();

                //creator 1
                $houseHold = WhogetHouseHold::where('trust_id', $onboardbacis->id)->where(function ($q) {
                    $q->where('household_owner', 1)->orWhere('household_owner', 'both');
                })
                    ->get();
                $autoMobile = WhogetAutoMobile::where('trust_id', $onboardbacis->id)->where(function ($q) {
                    $q->where('automobile_owner', 1)->orWhere('automobile_owner', 'both');
                })
                    ->get();
                $businessAssets = TrustBusinessIntrest::where('trust_id', $onboardbacis->id)->where(function ($q) {
                    $q->where('business_entity_owns', 1)->orWhere('business_entity_owns', 'both');
                })
                    ->get();
                $financialAssets = TrustFinancialAssets::where('trust_id', $onboardbacis->id)->where(function ($q) {
                    $q->where('financial_entity_owns', 1)->orWhere('financial_entity_owns', 'both');
                })
                    ->get();
                $lifeInsuranceAssets = TrustLifeInsurance::where('trust_id', $onboardbacis->id)->where(function ($q) {
                    $q->where('insurance_entity_owns', 1)->orWhere('insurance_entity_owns', 'both');
                })
                    ->get();
                $realEstateAssets = TrustRealEstate::where('trust_id', $onboardbacis->id)->where(function ($q) {
                    $q->where('realestate_entity_owned', 1)->orWhere('realestate_entity_owned', 'both');
                })
                    ->get();
                //creator 2
                $houseHold2 = WhogetHouseHold::where('trust_id', $onboardbacis->id)->where(function ($q) {
                    $q->where('household_owner', 2)->orWhere('household_owner', 'both');
                })
                    ->get();
                $autoMobile2 = WhogetAutoMobile::where('trust_id', $onboardbacis->id)->where(function ($q) {
                    $q->where('automobile_owner', 2)->orWhere('automobile_owner', 'both');
                })
                    ->get();
                $businessAssets2 = TrustBusinessIntrest::where('trust_id', $onboardbacis->id)->where(function ($q) {
                    $q->where('business_entity_owns', 2)->orWhere('business_entity_owns', 'both');
                })
                    ->get();
                $financialAssets2 = TrustFinancialAssets::where('trust_id', $onboardbacis->id)->where(function ($q) {
                    $q->where('financial_entity_owns', 2)->orWhere('financial_entity_owns', 'both');
                })
                    ->get();
                $lifeInsuranceAssets2 = TrustLifeInsurance::where('trust_id', $onboardbacis->id)->where(function ($q) {
                    $q->where('insurance_entity_owns', 2)->orWhere('insurance_entity_owns', 'both');
                })
                    ->get();
                $realEstateAssets2 = TrustRealEstate::where('trust_id', $onboardbacis->id)->where(function ($q) {
                    $q->where('realestate_entity_owned', 2)->orWhere('realestate_entity_owned', 'both');
                })
                    ->get();

                $pro = view('client.dashboard.templates-samples.lastwill-latest', compact(
                    'temps',
                    'caseId',
                    'onboardbacis',
                    'teamExecutor',
                    'teamGardian',
                    'clientCaseData',
                    'houseHold',
                    'autoMobile',
                    'realEstateAssets',
                    'businessAssets',
                    'lifeInsuranceAssets',
                    'financialAssets',
                    'houseHold2',
                    'autoMobile2',
                    'realEstateAssets2',
                    'businessAssets2',
                    'lifeInsuranceAssets2',
                    'financialAssets2'
                ))->render();

                DB::table('case_template_selected')->where('case_id', $id)->where('template_id', $tempId)
                    ->update(['is_temp_generate' => 1, 'details' => $pro, 'updated_at' => now()]);
            }elseif ($tempId == 12) {
                $primarySuccessor = TeamTrustee::where('trusrtee_backup','primary')->where('trust_id', $onboardbacis->id)->first();
                $secondarySuccessor = TeamTrustee::where('trusrtee_backup','backup1')->where('trust_id', $onboardbacis->id)->first();

                $pro = view('client.dashboard.templates-samples.certification_of_trust', compact('temps', 'caseId', 'onboardbacis','primarySuccessor','secondarySuccessor'))->render();

                DB::table('case_template_selected')->where('case_id', $id)->where('template_id', $tempId)
                    ->update(['is_temp_generate' => 1, 'details' => $pro, 'updated_at' => now()]);

                    }


            DB::commit();

            return redirect()->route('attorney.ckanban.case', [$caseId, $stage])->with('info', 'Template successfully Generated');
            // dd($temp);
        } catch (\Throwable $th) {
            DB::rollBack();

            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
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

        $clientCase = ClientCase::find($caseId);

        $check = User::where('id', $clientCase->client_id)->value('onboarding_completed_steps');
        $client = User::where('id', $clientCase->client_id)->first();

        //  if ($check == 6) { // if value is 6  it means that client has complete his onboarding process
        # code...

        //step 1
        $basicInfo = OnboardingBasicInformation::where('user_id', $clientCase->client_id)->first();
        $settlorId = BasicInfoCreator::where('basic_info_id', $basicInfo->id)->pluck('id');
        $checksettlor2 = BasicInfoCreator::where('basic_info_id', $basicInfo->id)->count();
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
        $WhogetFinancialAsset = WhogetFinancialAsset::where('trust_id', $basicInfo->id)->latest()->get();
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
            $teamFinancialAgent2 = TeamFinancialAgent::where('trust_id', $basicInfo->id)->where('sattlor_id', $settlorId[1])->get()->toArray();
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

        return view('attorney.cases.case-detail', compact(
            'check',
            'checksettlor2',
            'basicInfo',
            'client',
            'clientCase',
            'trustRealEstate',
            'trustBusinessIntrest',
            'trustLifeInsurance',
            'trustFinancialAssets',
            'liabilities',
            'WhogetRealEstate',
            'WhogetBusinessInterest',
            'WhogetLifeInsurance',
            'WhogetFinancialAsset',
            'whoGetInsuranceSettlor1',
            'whoGetInsuranceSettlor2',
            'InsuranceSpouseGiftSettlor1',
            'InsuranceSpouseGiftSettlor2',
            'InsuranceChildGiftSettlor1',
            'InsuranceChildGiftSettlor2',
            'InsuranceBeneficiaryGiftSettlor1',
            'InsuranceBeneficiaryGiftSettlor2',
            'whoGetAccounts' ,
            'AccountsSpouseGifts' ,
            'AccountsChildGifts' ,
            'AccountsBeneficiaryGifts' ,
            'WhogetAutoMobile',
            'WhogetHouseHold',
            'teamTrustee',
            'teamExecutor',
            'teamExecutor2',
            'teamGuardian',
            'teamHealthcareAgent',
            'teamHealthcareAgent2',
            'teamFinancialAgent',
            'teamFinancialAgent2',
            'advancedirectives',
            'advancedirectives2',
            'consideration',
            'caseNotes'
        ));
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
            // ->where('onboarding_completed_steps', 7)
            ->latest()->get(); // 6 means that client has completed his 6 steps of onboarding

        return view('attorney.cases.edit-case', compact('clientcase', 'clients', 'templates', 'caseTypes', 'managers', 'advisors', 'attorney'))->render();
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
        //
    }
}
