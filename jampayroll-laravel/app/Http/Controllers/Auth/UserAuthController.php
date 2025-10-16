<?php
namespace App\Http\Controllers\Auth;
use App\Models\User;
use App\Enums\RoleEnum;
use App\Models\Company;
use App\Mail\TwoFactorMail;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Mail\TwoFactorCodeMail;
use App\Models\PasswordResetOtp;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;

class UserAuthController extends Controller
{
    public function register(Request $request)
    {
        // Validate form inputs 
        $validator = Validator::make($request->all(), [
            'company_name' => 'required|string|max:255',
            'company_trn' => 'required|string|max:255',
            'company_nis' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'company_phone' => 'required|string|max:20',
            'company_address' => 'required|string|max:255',
            'company_city' => 'required|string|max:255',
            'company_post_office' => 'nullable|string|max:255',
            'company_parish' => 'nullable|string|max:255',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();

        try {
            // Create user
            $user = User::create([
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);
            $user->assignRole(RoleEnum::ADMIN->value);

            // Create company linked to user
            $company = Company::create([
                'user_id' => $user->id,
                'company_name' => $request->company_name,
                'company_trn' => $request->company_trn,
                'company_nis' => $request->company_nis,
                'company_phone' => $request->company_phone,
                'company_address' => $request->company_address,
                'company_city' => $request->company_city,
                'company_post_office' => $request->company_post_office,
                'company_parish' => $request->company_parish,
            ]); 

            // Handle OTP generation and sending
            $twoFactorCode = mt_rand(100000, 999999);
            $saved_otp=PasswordResetOtp::create([
                'email' => $request->input('email'),
                'otp' => $twoFactorCode,
                'request' => 'register',
                'token' => Str::random(60),
                'expires_at' => now()->addMinutes(15), 
            ]);
            Mail::to($request->email)->send(new TwoFactorMail($twoFactorCode));
            // End  OTP handling

            DB::commit();
            return redirect()->route('two_factor_form',['request'=>'register','token'=>$saved_otp->token])->with('status', "A verification code has been sent to your email.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->with('error', 'Something went wrong! ' . $e->getMessage())
                ->withInput();
        }
    }

    // Verify OTP For Register
    public function twoFactorForRegister(Request $request) {
        $request->validate([
            'otp' => 'required|numeric|digits:6|exists:password_reset_otps,otp',
        ], [
            'otp.exists' => 'Invalid OTP. Please try again.',
        ]);

        try {
            $token = $request->query('token');
            $otp = PasswordResetOtp::where('token', $token)->where('request','register')->orderBy('created_at','desc')->first();

            if (!$otp) {
                return back()->withErrors(['error_token' => 'Invalid token or OTP. Please try again.']);
            }

            if ($otp->otp !== $request->input('otp')) {
                return back()->withErrors(['otp' => 'Invalid token or OTP. Please try again.']);
            }

            if ($otp != null && $otp->expires_at < now()) {
                return back()->withErrors(['token' => 'Your OTP has expired'])->with('otp_expired', true);
            }

            $user = User::where('email', $otp->email)->first();
            if (!$user) {
                return back()->withErrors(['error_token' => 'Invalid token or OTP. Please try again.']);
            }

            $user->update(['verify' => '1']);
            Auth::login($user); 
 
            // Clear the OTP record
            $otp->delete();

            return redirect()->route('welcome_company', ['company_id' => encrypt_id($user->company->id)])->with('success', 'Registration successful! Welcome to your dashboard.');
        } catch (\Exception $e) {
            // Log the error for debugging
            \Log::error('Two-factor verification error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    // resendOTP
    public function resendOTP(Request $request) {
        $request->validate([
            'token' => 'required|string|exists:password_reset_otps,token',
        ], [
            'token.exists' => 'Invalid token or OTP. Please try again.',
        ]);

        try {
            $token = $request->input('token');
            // delete otp
            $currentToken=PasswordResetOtp::where('token', $token)->where('request','register')->first();
            // generate new otp
            $twoFactorCode = mt_rand(100000, 999999);
            PasswordResetOtp::create([
                'email' => $currentToken->email,
                'otp' => $twoFactorCode,
                'request' => 'register',
                'token' => $token,
                'expires_at' => now()->addMinutes(15), 
            ]);
            Mail::to($currentToken->email)->send(new TwoFactorMail($twoFactorCode));
            // Clear the OTP record
            $currentToken->delete();
            return redirect()->back()->with('success', 'OTP resent successfully. Please check your email.');
        } catch (\Exception $e) {
            // Log the error for debugging
            \Log::error('Two-factor verification error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    // Verify OTP
    public function twoFactor(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric|digits:6|exists:password_reset_otps,otp',
        ], [
            'otp.exists' => 'Invalid OTP. Please try again.',
        ]);
        try {
            $token = $request->query('token');
            $otp = PasswordResetOtp::where('token', $token)->first();

            if (!$otp) {
                return back()->withErrors(['error_token' => 'Invalid OTP. Please try again.']); 
            }

            if ($otp->otp !== $request->input('otp')) {
                return back()->withErrors(['otp' => 'Invalid OTP. Please try again.']);
            }
            
            // Check if the token has expired
            if ($otp != null && $otp->expires_at < now()) {
                return back()->withErrors(['token' => 'Your OTP has expired']);
            }

            $newPassword = base64_decode($otp->new_password);
            $status = Password::reset(
                ['email'=> $otp->email, 'password' => $newPassword, 'password_confirmation' => $newPassword, 'token' => $otp->token],
                function ($user, $password) {
                    $user->forceFill([
                        'password' => Hash::make($password),
                    ])->save();
                }
            );

            if ($status === Password::PASSWORD_RESET) {
                PasswordResetOtp::where('email', $otp->email)->where('request','reset_password')->delete();
                return redirect()
                    ->route('login')
                    ->with('success', 'Password reset successful. Please login with your new password.');
            }
        } catch (\Exception $e) {
            // Log the error for debugging
            \Log::error('Two-factor verification error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }
}
