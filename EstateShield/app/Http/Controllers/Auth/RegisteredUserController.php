<?php
namespace App\Http\Controllers\Auth;

use App\events\SetNotification;
use App\Http\Controllers\Controller;
use App\Models\IpHistory;
use App\Models\User;
use App\Models\userInvite;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {

        return view('client.auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {

        $request->validate([
            'full_name'              => ['string', 'max:255'],
            'email'                  => ['required', 'string', 'email', 'max:255', 'unique:' . User::class],
            'password'               => ['required', 'confirmed', Rules\Password::defaults()],
            'contact'                => ['required', 'string', 'max:255'],
            'address'                => ['required', 'string', 'max:255'],
            'promotional_sms_status' => 'required',
            // 'g-recaptcha-response' => 'required',
        ]);

        // Verify the reCAPTCHA response with Google's API
        // $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
        //     'secret' => '6LcwcKAqAAAAAJGsZ17r4_5Q5BElhSsvGBpaI0_i',
        //     'response' => $request->input('g-recaptcha-response'),
        // ]);

        // // If reCAPTCHA validation fails, return an error message in the normal HTML flow
        // if (!$response->json('success')) {
        //     // ReCAPTCHA failed, return to the previous page with an error
        //     return back()->withErrors(['g-recaptcha-response' => 'ReCAPTCHA validation failed. Please try again.']);
        // }

        $otp  = rand(10000, 99999);
        $user = User::create([
            'first_name'             => $request->first_name ?? '',
            'last_name'              => $request->last_name ?? '',
            'full_name'              => $request->input('full_name') ?: ($request->input('first_name') . ' ' . $request->input('last_name')),
            'email'                  => $request->email,
            'password'               => Hash::make($request->password),
            'address'                => $request->address ?? '',
            'promotional_sms_status' => $request->promotional_sms_status ?? 'no',
            'city'                   => $request->city,
            'state'                  => $request->state,
            'zip_code'               => $request->zip_code,
            'added_by'               => $request->added_by,
            'contact'                => $request->contact,
            'otp'                    => $otp,
            'otp_expiry_time'        => now()->addMinutes(3),
            'client_case_type'       => 'gavel',
        ]);

        event(new Registered($user));

        userInvite::where('email', $user->email)->delete();
        // Auth::login($user);
        if ($user) {
            // dd($user);
            $user->assignRole($request->role_type);
            //2f logic
            $ip = $request->getClientIp();

            $deviceFingerprint = generateDeviceFingerprint($request);

            IpHistory::create([
                'user_id'            => $user->id,
                'ip_address'         => $ip,
                'device_fingerprint' => $deviceFingerprint,
            ]);
            $otp                   = rand(10000, 99999);
            $user->otp             = $otp;
            $user->otp_expiry_time = now()->addMinutes(3);
            $user->otp_status      = 'unverified';
            $user->update();

            $sendNotification = new SetNotification();
            //  $useremail = 'm.jawadkhan020@gmail.com';
            $useremail           = $user->email ?? '';
            $client['user_name'] = $user->first_name . ' ' . $user->last_name;
            $client['email']     = $useremail;
            $client['otp']       = $otp ?? '';
            $client['message']   = 'Please use the OTP code below to verify your account.';
            $client['url']       = url('user.account.verify', Crypt::encrypt($user->id));
            $sendNotification->OTPNotification($client, $useremail);
            if ($request->has('package_id')) {
                $packageId = $request->input('package_id');
                session(['package_id' => $packageId]);

            }
            return redirect()->route('user.account.verify', Crypt::encrypt($user->id))
                ->with('warning', 'Your account is not verified. We have sent an OTP to your email. Please verify your account before logging in.');
            //end 2f logic
            // if($request->role_type =="Client"){
            if ($request->role_type == "Client") {

                Auth::login($user);

                if ($request->has('package_id')) {
                    return redirect('/client/package/' . base64_encode($user->id) . '?id=' . $request->package_id);
                } else {

                    return redirect('/client/package/' . base64_encode($user->id));
                }
            } else {

                return redirect()->route('login')->withErrors(['register_user' => 'Register successfully!']);
            }

        } else {

            return back()->with('warning', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }

        // return redirect(RouteServiceProvider::HOME);
    }
}
