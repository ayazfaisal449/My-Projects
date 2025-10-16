<?php

namespace App\Http\Controllers\Auth;

use Carbon\Carbon;
use App\Mail\TwoFactorMail;
use Illuminate\Http\Request;
use App\Models\PasswordResetOtp;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Foundation\Auth\ResetsPasswords;

class ResetPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset requests
    | and uses a simple trait to include this behavior. You're free to
    | explore this trait and override any methods you wish to tweak.
    |
    */

    use ResetsPasswords;

    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => ['required','email','exists:users,email'],
            'password' => ['required', 'confirmed', 'min:8']
        ]);

        try {
            // Get the OTP/token record
            $otpQuery = PasswordResetOtp::where('token', $request->token);
            
            $otp = $otpQuery->first();
            // Check if the token has expired
            if ($otp != null && $otp->expires_at < now()) {
                return back()->withErrors(['token' => 'Your OTP has expired, please request a new one.']);
            }

            if ($otpQuery->exists()) {
                return back()->withErrors(['token' => 'Please check your email for the existing OTP']);
            }

            $twoFactorCode = mt_rand(100000, 999999);
            PasswordResetOtp::create([
                'email' => $request->input('email'),
                'otp' => $twoFactorCode,
                'new_password' => base64_encode($request->input('password')),
                'token' => $request->input('token'),
                'expires_at' => now()->addMinutes(15), 
            ]);

            Mail::to($request->email)->send(new TwoFactorMail($twoFactorCode));
            return redirect()->route('two_factor_form',['token'=>$request->input('token')])->with('status', "A verification code has been sent to your email.");
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['status' => 'Something went wrong. Please try again.']);
        }

        return back()->withErrors(['email' => __($status)]);
    }


    /**
     * Where to redirect users after resetting their password.
     *
     * @var string
     */
    protected $redirectTo = '/home';
}
