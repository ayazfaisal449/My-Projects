<?php

namespace App\Http\Controllers\casemanager;

use App\Http\Controllers\Controller;
use App\Models\AdvanceMedicalDirectives;
use App\Models\BasicInfoCreator;
use App\Models\CaseColor;
use App\Models\CaseNote;
use App\Models\CaseType;
use App\Models\ClientCase;
use App\Models\DocumentManager;
use App\Models\Liabilities;
use App\Models\OnboardingBasicInformation;
use App\Models\SpacialConsideration;
use App\Models\TeamExecutor;
use App\Models\TeamFinancialAgent;
use App\Models\TeamGuardian;
use App\Models\TeamHealthcareAgent;
use App\Models\TeamTrustee;
use App\Models\Templates;
use App\Models\TrustBusinessIntrest;
use App\Models\TrustFinancialAssets;
use App\Models\TrustLifeInsurance;
use App\Models\TrustRealEstate;
use App\Models\User;
use App\Models\userInvite;
use App\Models\WhoGetAccountGiftReceiver;
use App\Models\WhogetAutoMobile;
use App\Models\WhogetBusinessInterest;
use App\Models\WhogetFinancialAsset;
use App\Models\WhogetHouseHold;
use App\Models\WhoGetInsuranceGiftReceiver;
use App\Models\WhogetLifeInsurance;
use App\Models\WhogetRealEstate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ManagerClientController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $clients = User::
        // where('added_by', Auth::id())->
        whereHas('roles', function ($query) {
            $query->where('name', 'Client');
        })->latest()->get();
        $invite = userInvite::latest()->where('added_by', Auth::id())->where('role_type', 'Client')->get();
        return view('case-manager.clients.index', compact('clients','invite'));
    }
    public function AjaxFilter($status)
    {
       if ($status ==0 || $status == 1) {   // 1 or 0 is check the active and inactive users
            $clients = User::whereHas('roles', function ($query) {
                $query->where('name', 'Client');
            })->where('status', $status)->latest()->get();
        }elseif($status ==7 || $status == 5){           //7 for users whose onboarding completed 5 for all incomplete onboarding users

            if ($status ==7) {
                $clients = User::whereHas('roles', function ($query) {
                    $query->where('name', 'Client');
                })->where('onboarding_completed_steps', $status)->latest()->get();
            }else{
                $clients = User::whereHas('roles', function ($query) {
                    $query->where('name', 'Client');
                })->where(function($query){

                    $query->where('onboarding_completed_steps', '!=', '6')
                    ->orWhere('onboarding_completed_steps', null);
                })->latest()->get();
            }
        }
        else {
            $clients = User::whereHas('roles', function ($query) {
                $query->where('name', 'Client');
            })->latest()->get();
        }




      return view('case-manager.clients.filter-clients',compact('clients'))->render();

    }

    public function CleintCasedetails($id)
    {

        // $caseId = decrypt($id);
        $client_id = decrypt($id);

        $clientCase = "";

         $check = User::where('id', $client_id)->value('onboarding_completed_steps');
         $client = User::where('id', $client_id)->first();

        //  if ($check == 6) { // if value is 6  it means that client has complete his onboarding process
            # code...

        //step 1
        $basicInfo = OnboardingBasicInformation::where('user_id', $client_id)->first();
        if(!empty($basicInfo)){
        $settlorId = BasicInfoCreator::where('basic_info_id', $basicInfo->id)->pluck('id');
        $checksettlor2 = BasicInfoCreator::where('basic_info_id', $basicInfo->id)->count();
        //step 2
           $trustRealEstate = TrustRealEstate::where('user_id', $client_id)->latest()->get();
           $trustBusinessIntrest = TrustBusinessIntrest::where('user_id', $client_id)->latest()->get();
           $trustLifeInsurance = TrustLifeInsurance::where('user_id', $client_id)->latest()->get();
           $trustFinancialAssets = TrustFinancialAssets::where('user_id', $client_id)->latest()->get();
           //step 3
        $liabilities = Liabilities::where('user_id', $client_id)->get();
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
            }else{
                $settlorId="";
                $checksettlor2= "";
                $trustRealEstate="";
                $trustBusinessIntrest="";
                $trustLifeInsurance="";
                $trustFinancialAssets="";
                $liabilities = "";
                $WhogetRealEstate="";
                $WhogetBusinessInterest="";
                $WhogetLifeInsurance="";
                $WhogetFinancialAsset="";

                $whoGetInsuranceSettlor1="";
                $whoGetInsuranceSettlor2="";
                $InsuranceSpouseGiftSettlor1="";
                $InsuranceSpouseGiftSettlor2="";
                $InsuranceChildGiftSettlor1="";
                $InsuranceChildGiftSettlor2="";
                $InsuranceBeneficiaryGiftSettlor1="";
                $InsuranceBeneficiaryGiftSettlor2="";
                $whoGetAccounts ="";
                $AccountsSpouseGifts ="";
                $AccountsChildGifts ="";
                $AccountsBeneficiaryGifts ="";

                $WhogetHouseHold="";
                $WhogetAutoMobile="";
                $teamTrustee="";
                $teamExecutor="";
                $teamExecutor2="";
                $teamGuardian="";
                $teamHealthcareAgent="";
                $teamHealthcareAgent2="";
                $teamFinancialAgent="";
                $teamFinancialAgent2="";
                $advancedirectives="";
                $advancedirectives2="";
                $consideration="";
            }
            //   $caseNotes = CaseNote::where(['case_id' => $caseId])->get();
            $caseNotes = "";
            //   dd($WhogetRealEstate );


            return view('case-manager.clients.client-case-detail', compact('check','checksettlor2','client','basicInfo','clientCase',
            'trustRealEstate','trustBusinessIntrest','trustLifeInsurance','trustFinancialAssets','liabilities',
            'WhogetRealEstate','WhogetBusinessInterest','WhogetLifeInsurance','WhogetFinancialAsset','WhogetAutoMobile','WhogetHouseHold',
            'whoGetInsuranceSettlor1','whoGetInsuranceSettlor2','InsuranceSpouseGiftSettlor1','InsuranceSpouseGiftSettlor2',
            'InsuranceChildGiftSettlor1','InsuranceChildGiftSettlor2','InsuranceBeneficiaryGiftSettlor1','InsuranceBeneficiaryGiftSettlor2',
            'whoGetAccounts','AccountsSpouseGifts','AccountsChildGifts','AccountsBeneficiaryGifts',
            'teamTrustee','teamExecutor','teamExecutor2','teamGuardian','teamHealthcareAgent','teamHealthcareAgent2','teamFinancialAgent','teamFinancialAgent2',
            'advancedirectives','advancedirectives2','consideration','caseNotes'));


        // }else{
        //     return back()->with('error', 'Client onboarding process cannot completed!!');
        // }
    // return view('case-manager.clients.client-case-detail');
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
    public function show($id)
    {
          $id = decrypt($id);
          $data = User::find($id);
          $check = User::where('id', $id)->value('onboarding_completed_steps');

        //   if ($check >=1) { // if value is 6  it means that client has complete his onboarding process
          $templates = Templates::get();
          $clientCase = ClientCase::where('client_id', $id)->get();
          $caseColor = CaseColor::get()->toArray();
          $caseTypes = CaseType::get();
          $clientDocuments = DocumentManager::where('client_id', $id)->get();


          $managers = User::whereHas('roles', function ($query) {
              $query->where('name', 'Case Manager');
          })->where('status', 1)->latest()->get();
          $advisors = User::whereHas('roles', function ($query) {
              $query->where('name', 'Advisor');
          })->where('status', 1)->latest()->get();
          $attorney = User::whereHas('roles', function ($query) {
              $query->where('name', 'Attorney');
          })->where('status', 1)->latest()->get();

          $client = User::find($id);

        return view('case-manager.clients.detail', compact('data','clientDocuments','templates', 'caseTypes','managers','advisors','attorney','caseColor','clientCase'));
    // } else {

    //     return back()->with('error', 'Client Onboarding isn`t completed yet. !!');
    // }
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
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:users,email,' .$request->id?? '',
        ]);

        if ($validator->fails()) {
            return back()->with('error', 'Validation Error '.$validator->messages());
        }

        try {

            DB::beginTransaction();
            $admin = User::find($request->id);
            $data = $request->all();
            $admin->update($data);
            DB::commit();
            if (isset($data['active_step'])) {

                $activeStep = $data['active_step'];
                $clientId = encrypt($data['id']);

                return redirect()->to('/casemanager/clients/'.$clientId.'?step='.$activeStep)->with('info', 'Client Update Successfully!!');

            }else{
                return back()->with('info', 'Client Update Successfully!!');
            }
  } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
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
        $invite = User::find($id);


        if ($invite) {
           $invite->delete();
            return back()->with('info', 'User Deleted Successfully!');
        }else{

            return back()->with('error', 'Not Found!!');

        }
    }
}
