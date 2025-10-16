<?php

namespace App\Http\Controllers\Auth;

use App\events\SetNotification;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\IpHistory;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {

        $request->authenticate();

        // Process device type and screen resolution
        $deviceType = $request->input('device_type');
        $screenResolution = $request->input('screen_resolution');

        //not allowed inactive user to login
        if (Auth::user()->status == 0) {

            Auth::guard('web')->logout();

            return back()->withErrors(['block_error', 'This user is blocked , please contact with management !!']);
        }

        $request->session()->regenerate();

        //2f logic
        // if (!Auth::user()->hasRole('Admin')) {

        //     $user = Auth::user();
        //     $ip = $request->getClientIp();

        //     $deviceFingerprint = generateDeviceFingerprint($request);

        //     $deviceCheck = IpHistory::where('user_id', $user->id)
        //         ->where('device_fingerprint', $deviceFingerprint)
        //         ->first();

        //     if (!$deviceCheck || $user->otp_status !== 'verified') {
        //         Auth::guard('web')->logout();

        //         $message = '';
        //         if (!$deviceCheck) {

        //             $message = 'Your device has changed. Please verify your OTP before logging in.';

        //             IpHistory::create([
        //                 'user_id' => $user->id,
        //                 'ip_address' => $ip,
        //                 'device_fingerprint' => $deviceFingerprint,
        //             ]);
        //         } else {

        //             $message = 'Your account is not verified. We have sent an OTP to your email. Please verify your account before logging in.';
        //         }

        //         if (RateLimiter::tooManyAttempts('otp-send-' . $user->id, 5)) {
        //             return back()->with('error', 'Too many OTP requests. Please try again later.');
        //         }
        //         $otp = rand(10000, 99999);
        //         $user->otp = $otp;
        //         $user->otp_expiry_time = now()->addMinutes(3);
        //         $user->otp_status = 'unverified';
        //         $user->save();

        //         $sendNotification = new SetNotification();
        //         //  $useremail = 'm.jawadkhan020@gmail.com';
        //         $useremail = $user->email ?? '';
        //         $client['user_name'] = $user->first_name . ' ' . $user->last_name;
        //         $client['email'] = $useremail;
        //         $client['otp'] = $otp ?? '';
        //         $client['message'] = 'Please use the OTP code below to verify your account.';
        //         $client['url'] = route('user.account.verify', Crypt::encrypt($user->id));
        //         $sendNotification->OTPNotification($client, $useremail);

        //        // Hit the rate limiter to track OTP requests
        //         RateLimiter::hit('otp-send-' . $user->id);

        //         return redirect()->route('user.account.verify', Crypt::encrypt($user->id))
        //             ->with('warning', $message);
        //     }

        // }
        //end 2f logic

        if (Auth::user()->hasRole('Admin')) {
            $home = 'admin/dashboard';
        } elseif (Auth::user()->hasRole('Case Manager')) {
            $home = 'casemanager/dashboard';
        } elseif (Auth::user()->hasRole('Client')) {

            $checkonboard = Auth::user();
            /*
                 This logic is temporary and is used to handle the flow for users
                 whose cases were added before Gavel integration. These users are
                 redirected to a subdomain that supports the manual case staging flow.
                Note: Remove this logic once all such users' cases are completed.
                */
            if ($checkonboard->client_case_type == 'manual') {

                Auth::guard('web')->logout();
                $loginToken = Crypt::encryptString(json_encode([
                    'user_id' => $checkonboard->id,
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

            //end redirect logic

            if ($checkonboard->is_paid != 1) {
                Auth::guard('web')->logout();
                if ($checkonboard->package_id) {
                    return redirect('/client/package/' . base64_encode($checkonboard->id) . '?id=' . $checkonboard->package_id);
                } else {

                    return redirect('/client/package/' . base64_encode($checkonboard->id));
                }
            } else {

                if ($checkonboard->onboarding_completed_steps >= 1) {

                    $home = 'client/dashboard';
                } else {
                    $home = 'client/onboarding';
                }
            }
        } elseif (Auth::user()->hasRole('Advisor')) {
            $home = 'advisor/dashboard';
        } elseif (Auth::user()->hasRole('Attorney')) {
            $home = 'attorney/dashboard';
        }

        return redirect()->intended($home);

        //  return redirect()->intended(RouteServiceProvider::HOME);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
