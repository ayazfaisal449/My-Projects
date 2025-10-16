<?php

namespace App\Http\Controllers\admin;

use App\events\SetNotification;
use App\Http\Controllers\Controller;
use App\Models\CaseColor;
use App\Models\ClientCase;
use App\Models\IpHistory;
use App\Models\Liabilities;
use App\Models\OnboardingBasicInformation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Crypt;
use App\Models\userInvite;
use App\Models\User;
use App\Models\TrustBusinessIntrest;
use App\Models\TrustFinancialAssets;
use App\Models\TrustLifeInsurance;
use App\Models\TrustRealEstate;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\URL;

class AuthController extends Controller
{
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function adminDashboard()
    {
        return view('admin.dashboard.index');
    }


    public function clientDashboard()
    {
        $trustRealEstate = TrustRealEstate::where('user_id', Auth::id())->latest()->get();
        $trustBusinessIntrest = TrustBusinessIntrest::where('user_id', Auth::id())->latest()->get();
        $trustLifeInsurance = TrustLifeInsurance::where('user_id', Auth::id())->latest()->get();
        $trustFinancialAssets = TrustFinancialAssets::where('user_id', Auth::id())->latest()->get();
        $liabilities = Liabilities::where('user_id', Auth::id())->latest()->get();
        $basicInfo = OnboardingBasicInformation::where('user_id', Auth::id())->first();

        return view('client.dashboard1.index', compact('trustRealEstate', 'trustBusinessIntrest', 'trustLifeInsurance', 'trustFinancialAssets', 'liabilities', 'basicInfo'));
    }

    public function clientCases() {}

    public function CaseManagerDashboard()
    {
        return view('case-manager.dashboard.index');
    }
    public function AdvisorDashboard()
    {
        $clientCase = ClientCase::where('advisor_id', Auth::id())->latest()->get();
        $caseColor = CaseColor::get()->toArray();
        return view('advisor.dashboard.index', compact('clientCase', 'caseColor'));
    }
    public function AttorneyDashboard()
    {

        // $clientCase = ClientCase::where('attorney_id', Auth::id())->latest()->get();// uncomment it when all manual cases completed and removed the below line
        $clientCase = ClientCase::where('attorney_id', Auth::id())
        ->whereHas('client', function ($query) {
    $query->where('client_case_type', 'gavel');
})->latest()->get();
        $caseColor = CaseColor::get()->toArray();
        return view('attorney.dashboard.index', compact('clientCase', 'caseColor'));
    }

    public function register($id)
    {
        $id = Crypt::decrypt($id);

        $data = userInvite::find($id);
        if ($data) {

            $check =  User::where('email', $data->email)->first();

            if ($check) {
                return redirect()->route('login')->withErrors(['already_register' => 'The user has been already registerd !']);
            }
            return view('auth.register', compact('data'));
        } else {
            return redirect()->route('login')->withErrors(['not_exist' => 'User Not Exist !']);
        }
    }

    //forgot password  functions

    public function forgot_password(Request $request)
    {


        return view('auth.forgot-password');
    }

    public function forgotPasswordSubmit(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string', 'email'],
            'g-recaptcha-response' => 'required',
        ]);

        // Verify the reCAPTCHA response with Google's API
        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => '6LcwcKAqAAAAAJGsZ17r4_5Q5BElhSsvGBpaI0_i',
            'response' => $request->input('g-recaptcha-response'),
        ]);

        // If reCAPTCHA validation fails, return an error message in the normal HTML flow
        if (!$response->json('success')) {
            // ReCAPTCHA failed, return to the previous page with an error
            return back()->withErrors(['g-recaptcha-response' => 'ReCAPTCHA validation failed. Please try again.']);
        }

        $check = User::where('email', $request->email)->first();

        if ($check) {
            //Generate Email Notification for admin, project_manager and director

            //   $programManagerEmail = $check->email;
            $programManagerEmail = $check->email;
            $programManagerProjectDetail['user_name'] = $check->full_name ?? $check->first_name;
            $programManagerProjectDetail['message'] = 'We hope this email finds you well. Please click on the below link to reset your password and access your account.';
            $programManagerProjectDetail['url'] = route('reset.password.form', Crypt::encrypt($check->id));
            $this->sendEmailNotification($programManagerProjectDetail, $programManagerEmail);
        } else {
            return redirect()->back()->withErrors(['wrong_data' => 'Email Does Not Exist']);
        }
        return redirect()->back()->withErrors(['reset_password' => 'Forgot Password Email has been sent']);
    }

    public function resetForm(Request $request, $id)
    {

        $adminID = Crypt::decrypt($id);

        return view('auth.reset-password', compact('adminID'));
    }

    public function resetFormSubmit(Request $request)
    {

        $request->validate([
            'password' => 'required|min:8',
            'confirm_password' => 'same:password',
        ]);

        User::find($request->id)->update(['password' => Hash::make($request->password)]);
        return redirect()->route('login')->withErrors(['reset_password' => 'Password successfully Resset!']);
    }

    public function sendEmailNotification($project, $receiverEmail)
    {

        Mail::send('email.send_invite', compact('project'), function ($message) use ($receiverEmail) {
            $message->to($receiverEmail)
                ->subject("Forgot Password!");
        });
    }

    function otpVerify(Request $request, $id)
    {

        $id = Crypt::decrypt($id);

        return view('auth.otp-verify', compact('id'));
    }
    public function resendOTP(Request $request, $id)
    {
        try {

            $user = User::findOrFail($id);
            // dd($user);
            if ($user) {

                if (!Carbon::now()->isAfter($user->otp_expiry_time)) {
                    return back()->with('warning', 'OTP cannot be resent until the current OTP expires.');
                }

                $otp = rand(10000, 99999);
                $user->otp = $otp;
                $user->otp_expiry_time = now()->addMinutes(3);
                $user->otp_status = 'unverified';
                $user->save();
                $sendNotification = new SetNotification();
                // $useremail = 'm.jawadkhan020@gmail.com';
                $useremail = $user->email ?? '';
                $client['user_name'] = $user->first_name . ' ' . $user->last_name ?? '';
                $client['otp'] = $otp ?? '';
                $client['message'] = 'Please use the below OTP code to verify your account';
                $client['url'] = route('user.account.verify', Crypt::encrypt($user->id));
                $sendNotification->OTPNotification($client, $useremail);
                return redirect()->route('user.account.verify', Crypt::encrypt($user->id))->with('info', 'OTP Successfully resend please check your email and verify your account!!');
            } else {
                // DB::rollBack();

                return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
    }
    public function otpConfirm(Request $request)
    {
        $user = User::findOrFail($request->id);

        if ($user->otp_status == 'verified') {
            return back()->with('warning', 'The Account has been already verified!');
        }
        // $currentTimestamp = now()->format('Y-m-d h:m:s'); // Get current timestamp
        // dd('current',$currentTimestamp,'expire',$user->otp_expiry_time);
        if (Carbon::now()->isAfter($user->otp_expiry_time)) {
            return back()->with('warning', 'The Otp is expired!');
        }

        $enteredOTP = implode('', $request->input('otp'));

        // Compare the entered OTP with the stored OTP
        if ($enteredOTP === $user->otp) {

            $user->otp_status = 'verified';
            $user->save();
            if ($user->hasRole('Client') && $user->is_paid != 1) {

                Auth::login($user);

                if (session()->has('package_id')) {
                    $packageId = session('package_id');
                    // dd($packageId);
                    session()->forget('package_id');

                    return redirect('/client/package/' . base64_encode($user->id) . '?id=' . $packageId);
                } else {

                    return redirect('/client/package/' . base64_encode($user->id));
                }

                // return redirect('/client/package/'.base64_encode($user->id));

            } else {

                return redirect()->route('login')->with('info', 'Your Account verified successfully!');;
            };
        } else {
            return back()->with('error', 'Invalid Verification Code');
        }
    }

    function deleteAllPending()
    {
        try {
            DB::beginTransaction();
            $deletedCount = User::whereHas('roles', function ($query) {
                $query->where('name', 'Client');
            })
                ->where('is_paid', '!=', 1)
                ->delete();
            DB::commit();

            return back()->with('info', "$deletedCount pending clients successfully deleted.");
        } catch (\Exception $e) {

            DB::rollBack();
            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
    }

    function get_client_ip(Request $request)
    {

        $clientIp = $request->getClientIp();
        $output = exec("arp -a $clientIp");
        dd('ip', $clientIp, 'mac', $output);
        if ($output) {
            // Split the output to extract the MAC address (assuming it's the first part)
            $mac_address = explode(' ', $output)[0];
        } else {
            // Handle the case where getmac fails (e.g., media disconnected)
            $mac_address = null;
        }
        dd($mac_address);
    }

    public function AutoLoginHandle(Request $request)
{
    // if (!$request->hasValidSignature()) {
    //     abort(403, 'Invalid or expired login link.');
    // }

    try {
        $token = $request->query('token');
        $data = json_decode(Crypt::decryptString($token), true);
        if (now()->timestamp - $data['timestamp'] > 120) {
            return response()->json(['error' => 'Token expired'], 400);
        }
        $user = User::findOrFail($data['user_id']);
          Auth::login($user);
          if (Auth::user()->hasRole('Client')) {
        if ($user->is_paid != 1) {
              Auth::logout();
                if ($user->package_id) {
                    return redirect('/client/package/' . base64_encode($user->id) . '?id=' . $user->package_id);
                } else {

                    return redirect('/client/package/' . base64_encode($user->id));
                }
            } else {
                if ($user->onboarding_completed_steps >= 1) {
                    $home = 'client/dashboard';
                } else {
                    $home = 'client/onboarding';
                }
                 return redirect()->intended($home);
            }
        }
        elseif (Auth::user()->hasRole('Admin')) {
            return redirect()->route('cases.index');
        }
        elseif (Auth::user()->hasRole('Case Manager')) {
            return redirect()->route('mcases.index');
        }
        elseif (Auth::user()->hasRole('Advisor')) {
            return redirect()->route('adcases.index');
        }
        elseif (Auth::user()->hasRole('Attorney')) {
            return redirect()->route('atcases.index');

        }else{
             Auth::guard('web')->logout();
            return redirect('/');
        }
    } catch (\Exception $e) {
        return redirect('/login')->withErrors(['error' => 'Auto-login failed. Please login manually.']);
    }
}
function switchManualGavelCase() {
                $loginToken = Crypt::encryptString(json_encode([
                    'user_id' => Auth::id(),
                    'timestamp' => now()->timestamp
                ]));
                $signedUrl = URL::temporarySignedRoute(
                    'autologin.redirect',
                    now()->addMinutes(2),
                    ['token' => $loginToken]
                );
                // Redirect to an endpoint in the second app that can handle the signed URL
                return redirect()->away("https://legacy.myestateshieldvi.com/auto-login?token=" . urlencode($loginToken) . "&signature=" . urlencode(parse_url($signedUrl, PHP_URL_QUERY)));

}
}
