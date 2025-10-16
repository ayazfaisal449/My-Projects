<?php
namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Auth\ForgotPasswordRequest;
use App\Http\Resources\Auth\PasswordResetResource;
use App\Http\Resources\ErrorResource;
use App\Models\PasswordResetCode;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    public function sendResetCode(ForgotPasswordRequest $request)
    {
        try {
            $user = User::where('email', $request->email)->first();

            if (! $user) {
                return new ErrorResource([
                    'message'    => 'User not found',
                    'errors'     => ['email' => ['The provided email does not exist in our system.']],
                    'statusCode' => 404,
                ]);
            }

            // Generate 6-digit code
            $code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);

            // Delete any existing codes
            PasswordResetCode::where('email', $request->email)->delete();

            // Create new reset code
            $resetCode = PasswordResetCode::create([
                'email'      => $request->email,
                'code'       => $code,
                'created_at' => now(),
            ]);

            // Send email with code
            $this->sendResetCodeEmail($user, $code);

            return response()->json([
                'success' => true,
                'message' => 'Reset code sent to your email',
                'data'    => new PasswordResetResource($resetCode),
                'code'    => app()->environment('local') ? $code : null,
            ]);

        } catch (Exception $e) {
            Log::error('Failed to send reset code', [
                'email' => $request->email,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return new ErrorResource([
                'message'    => 'Failed to send reset code',
                'code'       => 'reset_code_send_failed',
                'statusCode' => 500,
            ]);
        }
    }

    public function verifyResetCode(ForgotPasswordRequest $request)
    {
        try {
            return DB::transaction(function () use ($request) {
                $resetCode = PasswordResetCode::where('email', $request->email)
                    ->where('code', $request->code)
                    ->first();

                if (! $resetCode) {
                    return new ErrorResource([
                        'message'    => 'Invalid reset code or email',
                        'errors'     => [
                            'code' => ['The provided reset code is invalid or does not match the email address.'],
                        ],
                        'statusCode' => 422,
                    ]);
                }

                if ($resetCode->isExpired()) {
                    $resetCode->delete();
                    return new ErrorResource([
                        'message'    => 'Reset code has expired',
                        'errors'     => [
                            'code' => ['The reset code has expired. Please request a new password reset.'],
                        ],
                        'statusCode' => 410,
                    ]);
                }

                $token = Str::random(60);
                $resetCode->update(['token' => $token]);

                return response()->json([
                    'success' => true,
                    'message' => 'Code verified',
                    'data'    => new PasswordResetResource($resetCode),
                ]);
            });

        } catch (Exception $e) {
            Log::error('Password reset verification failed', [
                'email' => $request->email,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return new ErrorResource([
                'message'    => 'An error occurred while verifying the reset code',
                'code'       => 'reset_code_verification_failed',
                'statusCode' => 500,
            ]);
        }
    }

    protected function sendResetCodeEmail($user, $code)
    {
        try {
            Mail::send('emails.password-reset', [
                'user' => $user,
                'code' => $code,
            ], function ($message) use ($user) {
                $message->to($user->email);
                $message->subject('Your Password Reset Code');
            });
        } catch (Exception $e) {
            Log::error('Failed to send password reset email', [
                'email' => $user->email,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }
}
