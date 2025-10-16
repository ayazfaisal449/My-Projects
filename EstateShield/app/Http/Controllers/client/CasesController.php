<?php

namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use App\Models\ClientCase;
use App\Models\CaseColor;
use App\Models\DocumentManager;
use App\Models\OnboardingBasicInformation;
use App\Models\TeamExecutor;
use App\Models\TeamGuardian;
use App\Models\Templates;
use App\Models\TrustBusinessIntrest;
use App\Models\TrustFinancialAssets;
use App\Models\TrustLifeInsurance;
use App\Models\TrustRealEstate;
use App\Models\TeamFinancialAgent;
use App\Models\TeamHealthcareAgent;
use App\Models\AdvanceMedicalDirectives;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CasesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $clientCase = ClientCase::where('client_id', Auth::id())->latest()->get();
        $caseColor = CaseColor::get()->toArray();
        return view('client.dashboard.index', compact('clientCase', 'caseColor'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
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
    public function show($id,$stage)
    {
         set_time_limit(180);
        $activeStage =$stage;

    $caseId = decrypt($id);
    $clientCase = ClientCase::with('templates')->find($caseId);
     $clientDocuments = DocumentManager::where('client_id', Auth::id())->where('case_id', $caseId)->get();
    // $clientCase = ClientCase::find($id);
    $tasks = Task::where('case_id', $caseId)
    ->where(function($query) {
        $query->where('assign_to', Auth::id())
            ->orWhere('assign_by', Auth::id());
    })->get();

    return view('client.dashboard.cases-view', compact('clientCase','tasks','clientDocuments','caseId','activeStage'));

    }

    public function myVault()
    {

    //  $clientDocuments = DocumentManager::where('client_id', Auth::id())->where('case_id', $caseId)->get();

    $clientDocuments = DocumentManager::where('client_id', Auth::id())->get();

    return view('client.vault.index', compact('clientDocuments'));

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function clientTemplate($id)
    {

        $tempId = decrypt($id);
        // dd($tempId);
        // $temps = Templates::find($tempId);
        $onboardbacis = OnboardingBasicInformation::where('user_id', Auth::id())->first();


        // dd($teamGardian);
        if ($tempId == 1) {

            $businessAssets = TrustBusinessIntrest::where('user_id', Auth::id())->get();
            $financialAssets = TrustFinancialAssets::where('user_id', Auth::id())->get();
            $lifeInsuranceAssets = TrustLifeInsurance::where('user_id', Auth::id())->get();
            $realEstateAssets = TrustRealEstate::where('user_id', Auth::id())->get();

            return view('client.dashboard.templates-samples.revocable', compact('onboardbacis','businessAssets',
                                                 'financialAssets','lifeInsuranceAssets', 'realEstateAssets'));

        }elseif ($tempId == 2) {

        // for tempid = 2
        $teamExecutor = TeamExecutor::select('id','executor_name','executor_backup')->where('user_id', Auth::id())->get()->toArray();
        $teamGardian  = TeamGuardian::select('id','guardian_name','guardian_backup')->where('user_id', Auth::id())->get()->toArray();

            return view('client.dashboard.templates-samples.lastwill', compact('onboardbacis','teamExecutor','teamGardian'));
        }
        elseif ($tempId == 3) {
            $businessTrustAssets = TrustBusinessIntrest::where('user_id', Auth::id())->where('business_asset_type', 1)->get(); // 1 trust asset , 0 non-trust asset
            $financialTrustAssets = TrustFinancialAssets::where('user_id', Auth::id())->where('financial_asset_type', 1)->get();
            $lifeInsuranceTrustAssets = TrustLifeInsurance::where('user_id', Auth::id())->where('lifeinsurance_asset_type', 1)->get();
            $realEstateTrustAssets = TrustRealEstate::where('user_id', Auth::id())->where('realestate_asset_type', 1)->get();
           //dd($onboardbacis);
            return view('client.dashboard.templates-samples.trust', compact( 'onboardbacis','businessTrustAssets',
            'financialTrustAssets','lifeInsuranceTrustAssets', 'realEstateTrustAssets'));
        }
        elseif ($tempId == 4) {
            $financialTrustAssets = TrustFinancialAssets::where('user_id', Auth::id())->where('financial_asset_type', 2)->get();

            return view('client.dashboard.templates-samples.nontrust', compact('onboardbacis','financialTrustAssets'));
        }
        elseif ($tempId == 5) {

            return view('client.dashboard.templates-samples.assignment', compact('onboardbacis'));
        }
        elseif ($tempId == 6) {
            $financialAgent = TeamFinancialAgent::select('id', 'financial_agent_name','financial_agent_address','financial_agent_backup')
            ->where('user_id', Auth::id())->where('trust_id', $onboardbacis->id)->get();

            // dd($financialAgent);
            return view('client.dashboard.templates-samples.durablepower', compact('onboardbacis','financialAgent'));
        }
        elseif ($tempId == 7) {
            $healthcareAgent1 = TeamHealthcareAgent::where('healthcare_agent_backup','primary') ->where('user_id', Auth::id())->where('trust_id', $onboardbacis->id)->first();
            $healthcareAgent2 = TeamHealthcareAgent::where('healthcare_agent_backup','backup1') ->where('user_id', Auth::id())->where('trust_id', $onboardbacis->id)->first();

            $advanceDirectives = AdvanceMedicalDirectives::where('user_id', Auth::id())->where('trust_id', $onboardbacis->id)->first();
            // dd($advanceDirectives);
            //    dd($healthcareAgent1);
            return view('client.dashboard.templates-samples.advancedire', compact('onboardbacis', 'healthcareAgent1','healthcareAgent2','advanceDirectives'));
        }
        elseif ($tempId == 8) {

            return view('client.dashboard.templates-samples.instuction', compact('onboardbacis'));
        }else{
            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }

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
