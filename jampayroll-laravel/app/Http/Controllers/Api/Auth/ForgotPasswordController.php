<?php

namespace App\Http\Controllers\Api\Auth;

use App\Models\User;
use App\Mail\TwoFactorMail;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\PasswordResetOtp;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Http\Requests\Api\Auth\ResetApiRequest;
use App\Http\Requests\Api\Auth\VerifyOtpRequest;
use App\Http\Requests\Api\Auth\ChangePasswordRequest;
use App\Http\Requests\Api\Auth\ForgotPasswordRequest;

class ForgotPasswordController extends Controller
{
    public function store(ForgotPasswordRequest $request): JsonResponse
    {
        try {
            $email  = $request->input('email');
            $otpQuery = PasswordResetOtp::where('email', $email)->where('request', 'spa_reset_password');
    
            $otp = $otpQuery->first();
    
            // check if the otp is already exists and not expired
            if ($otpQuery->exists() && $otp->expires_at > now()) {
                return response()->json([
                    'success' => false,
                    'message' => 'OTP already sent, please check your email',
                    'data' => [],
                ]);
            }

            PasswordResetOtp::where('email', $email)->delete();

            $twoFactorCode = random_int(100000, 999999);
            $token = Str::random(60);
            $savedData = PasswordResetOtp::create([
                'email' => $request->input('email'),
                'otp' => $twoFactorCode,
                'request' => 'spa_reset_password',
                'token' => $token,
                'expires_at' => now()->addMinutes(15), 
            ]);
    
            Mail::to($request->email)->send(new TwoFactorMail($twoFactorCode));
    
            return response()->json([
                'success' => true,
                'message' => 'OTP sent successfully',
                'data' => [
                    'email' => $request->input('email'),
                    'token' => $savedData->token,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false,'message' => $e->getMessage(),'data' => []]);
        }
    }

    public function verifyOtp(VerifyOtpRequest $request): JsonResponse 
    {
        try {
            $token = $request->input('token');
            $otpCode = $request->input('otp');
            $otp = PasswordResetOtp::where('token', $token)->where('request','spa_reset_password')->first();

            if (!$otp) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid token or OTP',   
                    'data' => [],
                ],401);
            }

            if ($otp->expires_at < now()) {
                return response()->json([
                    'success' => false,
                    'message' => 'OTP has expired',
                    'data' => [],
                ],401);
            }

            if ($otp->otp !== $otpCode) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid token or OTP',
                    'data' => [],
                ],401);
            }

            $otp->update(['verified_at' => now()]);
            return response()->json([
                'success' => true,
                'message' => 'OTP verified successfully',
                'data' => [
                    'email' => $otp->email,
                    'token' => $otp->token,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false,'message' =>'An error occurred during verification','data' => []],500);
        }
    }

    public function resendOTP(ResetApiRequest $request): JsonResponse
    {
        try {
            $email = $request->input('email');
            $otp = PasswordResetOtp::where('email', $email)->where('request','spa_reset_password')->latest()->first();

            if($otp && $otp->expires_at > now()) {
                return response()->json([
                    'success' => false,
                    'message' =>'Please check your email for the existing OTP',
                    'data' => [
                        'email' => $email,
                    ],
                ],400);
            }

            PasswordResetOtp::where('email', $email)->where('request','spa_reset_password')->delete();

            $twoFactorCode = random_int(100000, 999999);
            $token = Str::random(60);
            $savedData = PasswordResetOtp::create([
                'email' => $email,
                'request' => 'spa_reset_password',
                'otp' => $twoFactorCode,
                'token' => $token,
                'expires_at' => now()->addMinutes(15),
            ]);
            Mail::to($email)->send(new TwoFactorMail($twoFactorCode));

            return response()->json([
                'success' => true,
                'message' => 'OTP sent successfully',
                'data' => [
                    'email' => $email,
                    'token' => $savedData->token,
                ],
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Could not process OTP request',
                'data' => []
            ], 500);
        }
    }

    public function resetPassword(ChangePasswordRequest $request): JsonResponse
    {
        try {
            $email = $request->input('email');
            $token = $request->input('token');
            $password = $request->input('password');

            $otp = PasswordResetOtp::where('email', $email)
            ->where('request','spa_reset_password')->where('token',$token)->first();

            if (!$otp) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid request',
                    'data' => [],
                ], 400);
            }

            if (!$otp->verified_at || $otp->verified_at < now()->subMinutes(15) || $otp->expires_at < now()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid request',
                    'data' => [],
                ], 400);
            }

            $user = User::where('email', $email)->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid request',
                    'data' => [],
                ], 400);
            }

            $user->update([
                'password' => Hash::make($request->input('password')),
            ]);
            PasswordResetOtp::where('email', $email)->where('request','spa_reset_password')->delete();

            return response()->json([
                'success' => true,
                'message' => 'Password reset successfully',
                'data' => [
                    'email' => $email,
                ],
            ]);

        }catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred',
                'data' => []
            ], 500);
        }
    }

}
