<?php

namespace App\Http\Controllers\admin;

use App\Models\DocumentManager;
use App\Models\User;
use App\Models\userInvite;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Crypt;
use App\Models\CaseType;
use App\Models\Templates;
use App\Models\ClientCase;
use App\Models\CaseColor;

use App\Models\OnboardingBasicInformation;
use App\Models\BasicInfoCreator;
use App\Models\BasicInfoBeneficiar;
use App\Models\TrustRealEstate;
use App\Models\TrustBusinessIntrest;
use App\Models\TrustLifeInsurance;
use App\Models\TrustFinancialAssets;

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
use App\Models\Subscription;
use App\Models\WhoGetAccountGiftReceiver;
use App\Models\WhoGetInsuranceGiftReceiver;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;

use DB;
use Illuminate\Support\Facades\Hash;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = User::whereHas('roles', function ($query) {
            $query->where('name', 'Client');
        })->where('is_paid', 1)->latest()->get();

        $pending_check_outs = User::whereHas('roles', function ($query) {
            $query->where('name', 'Client');
        })->where('is_paid', '!=', 1)->latest()->paginate(15);

        $invite = userInvite::where('role_type', 'Client')->latest()->get();

        return view('admin.client.index', compact('data', 'invite', 'pending_check_outs'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function AjaxFilter($status)
    {
        if ($status == 0 || $status == 1) {   // 1 or 0 is check the active and inactive users
            $data = User::whereHas('roles', function ($query) {
                $query->where('name', 'Client');
            })->where('is_paid', 1)->where('status', $status)->latest()->get();
        } elseif ($status == 7 || $status == 5) {           //7 for users whose onboarding completed 5 for all incomplete onboarding users

            if ($status == 7) {
                $data = User::whereHas('roles', function ($query) {
                    $query->where('name', 'Client');
                })->where('onboarding_completed_steps', $status)->latest()->get();
            } else {
                $data = User::whereHas('roles', function ($query) {
                    $query->where('name', 'Client');
                })->where(function ($query) {

                    $query->where('onboarding_completed_steps', '!=', '6')
                        ->orWhere('onboarding_completed_steps', null);
                })->latest()->get();
            }
        } else {
            $data = User::whereHas('roles', function ($query) {
                $query->where('name', 'Client');
            })->where('is_paid', 1)->latest()->get();
        }




        return view('admin.client.filter-clients', compact('data'))->render();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $request->validate([
            'fname' => 'required|string|min:2|max:255',
            'lname' => 'required|string|min:2|max:255',
            'email' => 'required|email|max:255',
        ]);

        $data = $request->all();
        $check = User::where('email', $request->email)->value('email');
        if ($check) {

            return redirect()->back()->with('warning', 'Email Of the given user is already exist!!');
        }
        $data['role_type'] = 'Client'; // 3 means that the role is Client
        $data['added_by'] = Auth::user()->id;
        $saved = userInvite::create($data);

        if ($saved) {

            // $usermail = $request->input('email')?? '';
            $usermail = $request->input('email') ?? '';
            $client_fname = $request->fname ?? '';
            $client_lname = $request->lname ?? '';
            $client['user_name'] = $client_fname . ' ' . $client_lname;
            $client['message'] = 'We hope this email finds you well. Please click on the below link to setup your account';
            $client['url'] = route('user.account.register', Crypt::encrypt($saved->id));
            $this->sendEmailNotification($client, $usermail);


            return back()->with('info', 'Client added Successfully and Email has been sent!!');
        } else {

            return redirect()->route('client.index')->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
    }
    public function RegisterManually(Request $request)
    {

        $request->validate([
            'fname' => 'required|string|min:2|max:255',
            'lname' => 'required|string|min:2|max:255',
            'email' => 'required|email|max:255',
        ]);

        $data = $request->all();
        $check = User::where('email', $request->email)->value('email');
        if ($check) {

            return redirect()->back()->with('warning', 'Email Of the given user is already exist!!');
        }
        // $data['added_by'] = Auth::user()->id;
        // $data['is_paid'] = 1;
        // $data['status'] = 1;
        // $data['password'] = Hash::make('12345678');
        // $data['full_name'] = $request->first_name.' '.$request->last_name;
        $saved = new user();
        $saved->added_by = Auth::user()->id;
        $saved->first_name = $request->fname;
        $saved->last_name = $request->lname;
        $saved->email = $request->email;
        $saved->is_paid = 1;
        $saved->status = 1;
        $saved->package_id = $request->package_id;
        $saved->description = $request->description;
        $saved->employer_group_name = $request->employer_group_name;
        $saved->register_type = $request->register_type;
        $saved->password = Hash::make('12345678');
        $saved->contact = $request->contact;
        $saved->full_name = $request->first_name . ' ' . $request->last_name;
        $saved->save();

        $saved->assignRole('Client');

        $subscription = new Subscription();
        $subscription->user_id = $saved->id;
        $subscription->plan_id = $request->package_id;
        $subscription->payment_type = $request->register_type;
        $subscription->month = Carbon::now()->format('F');
        $subscription->status = 'paid';
        $subscription->save();



        if ($saved) {

            // $usermail = $request->input('email')?? '';
            $usermail = $request->input('email') ?? '';
            $client_fname = $request->fname ?? '';
            $client_lname = $request->lname ?? '';
            $client['user_name'] = $client_fname . ' ' . $client_lname;
            $client['message'] = 'We hope this email finds you well. Please use these credentials to login your account. Login Email =' . $request->input('email') . ' And Password = 12345678 (Please update your password after login to secure your account)';
            $client['url'] = route('login');
            $this->sendEmailNotification($client, $usermail);


            return back()->with('info', 'Client added Successfully and Email has been sent!!');
        } else {

            return redirect()->route('client.index')->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
    }

    public function resendInvite($id)
    {

        $invite = userInvite::find($id);


        if ($invite) {

            // $usermail = $request->input('email')?? '';
            $usermail = $invite->email ?? '';
            $client_fname = $invite->fname ?? '';
            $client_lname = $invite->lname ?? '';
            $client['user_name'] = $client_fname . ' ' . $client_lname;
            $client['message'] = 'We hope this email finds you well. Please click on the below link to setup your account';
            $client['url'] = route('user.account.register', Crypt::encrypt($id));
            $this->sendEmailNotification($client, $usermail);


            return back()->with('info', 'Invitation resend Successfully!');
        } else {

            return back()->with('error', 'Not Found!!');
        }
    }

    public function deleteInvite($id)
    {

        $invite = userInvite::find($id);


        if ($invite) {
            $invite->delete();
            return back()->with('info', 'Invitation Deleted Successfully!');
        } else {

            return back()->with('error', 'Not Found!!');
        }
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
        $check = User::where('id', $id)->value('onboarding_completed_steps');

        // if ($check >=1) { // if value is 6  it means that client has complete his onboarding process
        $templates = Templates::get();
        $clientCase = ClientCase::where('client_id', $id)->latest()->get();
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
        return view('admin.client.detail', compact('client', 'clientDocuments', 'templates', 'caseTypes', 'managers', 'advisors', 'attorney', 'caseColor', 'clientCase'));

        // } else {

        //     return back()->with('error', 'Client onboarding process cannot completed!!');

        // }
    }

    public function CleintCasedetails($id)
    {
        // $caseId = decrypt($id);
        $client_id = decrypt($id);


        // $clientCase = ClientCase::find($caseId);
        $clientCase = "";

        $check = User::where('id', $client_id)->value('onboarding_completed_steps');
        $client = User::where('id', $client_id)->first();

        //  if ($check == 6) { // if value is 6  it means that client has complete his onboarding process
        # code...

        //step 1
        $basicInfo = OnboardingBasicInformation::where('user_id', $client_id)->first();
        if (!empty($basicInfo)) {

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
            } else {
                $InsuranceSpouseGiftSettlor2 = null;
            }
            $InsuranceChildGiftSettlor1 = WhoGetInsuranceGiftReceiver::where('trust_id', $basicInfo->id)
                ->where('who_get_insurance_id', $whoGetInsuranceSettlor1?->id)->where('relationship_type', 'child')
                ->get();
            $InsuranceChildGiftSettlor2 = WhoGetInsuranceGiftReceiver::where('trust_id', $basicInfo->id)
                ->where('who_get_insurance_id', $whoGetInsuranceSettlor2?->id)->where('relationship_type', 'child')
                ->get();
            $InsuranceBeneficiaryGiftSettlor1 = WhoGetInsuranceGiftReceiver::where('trust_id', $basicInfo->id)
                ->where('who_get_insurance_id', $whoGetInsuranceSettlor1?->id)->where('relationship_type', 'other_beneficiary')
                ->get();
            $InsuranceBeneficiaryGiftSettlor2 = WhoGetInsuranceGiftReceiver::where('trust_id', $basicInfo->id)
                ->where('who_get_insurance_id', $whoGetInsuranceSettlor2?->id)->where('relationship_type', 'other_beneficiary')
                ->get();

            //accounts
            $whoGetAccounts = WhogetFinancialAsset::where('trust_id', $basicInfo->id)
                // ->where('life_insurance_receiver', '1')
                ->first();
            $AccountsSpouseGifts = WhoGetAccountGiftReceiver::where('trust_id', $basicInfo->id)
                ->where('relationship_type', 'spouse')
                ->get();
            $AccountsChildGifts = WhoGetAccountGiftReceiver::where('trust_id', $basicInfo->id)
                ->where('relationship_type', 'child')
                ->get();
            $AccountsBeneficiaryGifts = WhoGetInsuranceGiftReceiver::where('trust_id', $basicInfo->id)
                ->where('relationship_type', 'other_beneficiary')
                ->get();
            //end new

            $WhogetFinancialAsset = WhogetFinancialAsset::where('trust_id', $basicInfo->id)->latest()->get();
            $WhogetHouseHold = WhogetHouseHold::where('trust_id', $basicInfo->id)->latest()->get();
            $WhogetAutoMobile = WhogetAutoMobile::where('trust_id', $basicInfo->id)->latest()->get();
            //    dd($whogetRealEstate);
            //step 5
            $teamTrustee = TeamTrustee::where('trust_id', $basicInfo->id)->get()->toArray();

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
            //    dd($advancedirectives2);
            //step 7
            $consideration = SpacialConsideration::where('trust_id', $basicInfo->id)->first();
        } else {
            $settlorId = "";
            $checksettlor2 = "";
            $trustRealEstate = "";
            $trustBusinessIntrest = "";
            $trustLifeInsurance = "";
            $trustFinancialAssets = "";
            $liabilities = "";
            $WhogetRealEstate = "";
            $WhogetBusinessInterest = "";
            $WhogetLifeInsurance = "";
            $WhogetFinancialAsset = "";

            $whoGetInsuranceSettlor1 = "";
            $whoGetInsuranceSettlor2 = "";
            $InsuranceSpouseGiftSettlor1 = "";
            $InsuranceSpouseGiftSettlor2 = "";
            $InsuranceChildGiftSettlor1 = "";
            $InsuranceChildGiftSettlor2 = "";
            $InsuranceBeneficiaryGiftSettlor1 = "";
            $InsuranceBeneficiaryGiftSettlor2 = "";
            $whoGetAccounts = "";
            $AccountsSpouseGifts = "";
            $AccountsChildGifts = "";
            $AccountsBeneficiaryGifts = "";


            $WhogetHouseHold = "";
            $WhogetAutoMobile = "";
            $teamTrustee = "";
            $teamExecutor = "";
            $teamExecutor2 = "";
            $teamGuardian = "";
            $teamHealthcareAgent = "";
            $teamHealthcareAgent2 = "";
            $teamFinancialAgent = "";
            $teamFinancialAgent2 = "";
            $advancedirectives = "";
            $advancedirectives2 = "";
            $consideration = "";
        }

        //   $caseNotes = CaseNote::where(['case_id' => $caseId])->get();
        $caseNotes = "";

        //   dd($WhogetRealEstate );
        if (auth()->user()->hasRole('Admin')) {

            return view('admin.client.client-case-detail', compact(
                'check',
                'checksettlor2',
                'client',
                'basicInfo',
                'clientCase',
                'trustRealEstate',
                'trustBusinessIntrest',
                'trustLifeInsurance',
                'trustFinancialAssets',
                'liabilities',
                'WhogetRealEstate',
                'WhogetBusinessInterest',
                'WhogetLifeInsurance',
                'whoGetInsuranceSettlor1',
                'whoGetInsuranceSettlor2',
                'InsuranceSpouseGiftSettlor1',
                'InsuranceSpouseGiftSettlor2',
                'InsuranceChildGiftSettlor1',
                'InsuranceChildGiftSettlor2',
                'InsuranceBeneficiaryGiftSettlor1',
                'InsuranceBeneficiaryGiftSettlor2',
                'whoGetAccounts',
                'AccountsSpouseGifts',
                'AccountsChildGifts',
                'AccountsBeneficiaryGifts',
                'WhogetFinancialAsset',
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
        // }else{
        //     return back()->with('error', 'Client onboarding process cannot completed!!');
        // }

    }

    public function statusUpdate($id)
    {

        $user = User::find($id);

        if ($user) {

            $user->status = $user->status === 0 ? 1 : 0;
            $user->save();


            return back()->with('info', 'User status updated Successfully');
        } else {

            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
    }

    public function caseNoteStore(Request $request)
    {

        try {
            $data = $request->all();
            $data['added_by'] = Auth::id();
            CaseNote::create($data);
            return back()->with('info', 'Case internal note store successfully');
            // $caseNotes = CaseNote::where(['case_id' => $request->case_id])->get();
            // return view('admin.client.case_note_partial',compact('caseNotes'))->render();
        } catch (\Exception $e) {

            return response()->json(['error' => 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.']);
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
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:users,email,' . $request->id ?? '',
        ]);

        if ($validator->fails()) {
            return back()->with('error', 'Validation Error ' . $validator->messages());
        }

        try {

            DB::beginTransaction();
            $admin = User::find($request->id);
            $data = $request->all();

            $admin->update($data);
            $subscription = Subscription::where('user_id', $request->id)->latest()->first();
            $subscription->plan_id = $request->package_id;
            $subscription->month = Carbon::now()->format('F');
            $subscription->status = 'paid';
            $subscription->save();
            // dd($subscription);
            DB::commit();
            if (isset($data['active_step'])) {

                $activeStep = $data['active_step'];
                $clientId = encrypt($data['id']);

                return redirect()->to('/admin/client/' . $clientId . '?step=' . $activeStep)->with('info', 'Client Update Successfully!!');
            } else {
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
        } else {

            return back()->with('error', 'Not Found!!');
        }
    }
    public function sendEmailNotification($project, $receiverEmail)
    {

        Mail::send('email.send_invite', compact('project'), function ($message) use ($receiverEmail) {
            $message->to($receiverEmail)
                ->subject("Setup Password of Your Account!");
        });
    }
    public function loginAsClient(Request $request, $id)
    {
        try {
            // Decrypt the ID and find the user
            $clientId = decrypt($id);
            $user = User::findOrFail($clientId);

            // Logout the current admin
            Auth::guard('web')->logout();

            // Login as the client
            Auth::login($user);

            // Redirect to the client dashboard
            return redirect()->route('client.dashboard')->with('success', 'Logged in as client successfully.');
        } catch (\Exception $e) {
            // Handle any other exceptions
            return redirect()->route('admin.dashboard')->with('error', 'An error occurred.');
        }
    }
    function clientCaseTypeUpdate(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:users,id',
            'client_case_type' => 'required|in:gavel,manual',
        ]);

        if ($validator->fails()) {
            return back()->with('error', 'Validation Error ' . $validator);
        }
        try {
            $user = User::findOrFail($request->id);
            $user->client_case_type = $request->client_case_type === 'manual' ? 'gavel' : 'manual';
            $user->update();
            return back()->with('info', 'User case advancing type Successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
    }
}
