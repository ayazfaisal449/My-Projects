<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password; // Added this import for email sending
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AuthController extends BaseController
{
    /**
     * Register a new user
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'             => 'required|string|max:255',
            'email'            => 'required|string|email|max:255|unique:users',
            'password'         => 'required|string|min:8|confirmed',
            'age'              => 'nullable|integer|min:13|max:120',
            'gender'           => 'nullable|in:male,female,other,prefer_not_to_say',
            'skill_level'      => 'nullable|string',
            'city'             => 'nullable|string',
            'state'            => 'nullable|string',
            'zip'              => 'nullable|string',
            'sport_type_ids'   => 'sometimes|nullable|array',
            'sport_type_ids.*' => 'integer|exists:sport_types,id',
            'added_by'         => 'nullable|exists:users,id',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        // Create user without payment verification for now
        $user = User::create([
            'name'           => $request->name,
            'email'          => $request->email,
            'password'       => Hash::make($request->password),
            'age'            => $request->age,
            'gender'         => $request->gender,
            'added_by'       => $request->added_by,
            'skill_level'    => $request->skill_level,
            'city'           => $request->city,
            'state'          => $request->state,
            'zip'            => $request->zip,
            'is_active'      => true,
                                       // We'll add payment verification later
            'signup_paid_at' => now(), // Temporary - remove this later
        ]);

        // Assign default user role
        $userRole = \Spatie\Permission\Models\Role::where('name', 'user')->where('guard_name', 'api')->first();
        if ($userRole) {
            $user->assignRole($userRole);
        }

        // Generate token
        $token = $user->createToken('auth_token')->accessToken;

        // Fire registered event
        event(new Registered($user));

        return response()->json([
            'success' => true,
            'message' => 'User registered successfully',
            'data'    => [
                'user'         => new UserResource($user->load('roles')),
                'access_token' => $token,
                'token_type'   => 'Bearer',
            ],
        ], 201);
    }

    /**
     * Login user
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|string|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        if (! Auth::attempt($request->only('email', 'password'))) {
            return $this->unauthorized('Invalid credentials');
        }

        $user = Auth::user();

        // Check if user is active
        if (! $user->is_active) {
            return $this->forbidden('Account is deactivated');
        }

        // Check if user has paid (we'll enhance this later)
        if (! $user->is_paid) {
            return $this->error('Payment required to access the platform', null, 402);
        }

        // Generate token
        $token = $user->createToken('auth_token')->accessToken;

        return $this->success([
            'user'         => new UserResource($user->load('roles')),
            'access_token' => $token,
            'token_type'   => 'Bearer',
        ], 'Login successful');
    }

    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        $request->user()->token()->revoke();

        return $this->success(null, 'Successfully logged out');
    }

    /**
     * Get authenticated user
     */
    public function user(Request $request)
    {
        $user = $request->user()->load('roles');

        return response()->json([
            'success' => true,
            'data'    => new UserResource($user),
        ]);
    }

    /**
     * Send password reset link
     */
    public function forgotPassword(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|string|email|exists:users,email',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors'  => $validator->errors(),
                ], 422);
            }

            $frontendUrl = env('FRONTEND_URL', 'http://localhost:3000');

            $status = Password::sendResetLink(
                $request->only('email'),
                function ($user, $token) use ($frontendUrl) {
                    try {
                        // Use the token provided by Laravel
                        $resetUrl = $frontendUrl . '/reset-password?token=' . $token . '&email=' . urlencode($user->email);

                        Mail::send('emails.password-reset', ['url' => $resetUrl], function ($message) use ($user) {
                            $message->to($user->email);
                            $message->subject('Password Reset Request');
                        });
                    } catch (\Exception $e) {
                        // Log the email sending error
                        \Log::error('Password reset email failed to send: ' . $e->getMessage(), [
                            'user_email' => $user->email,
                            'error'      => $e->getTraceAsString(),
                        ]);

                        // Re-throw to be caught by outer try-catch
                        throw $e;
                    }
                }
            );

            if ($status === Password::RESET_LINK_SENT) {
                return response()->json([
                    'success' => true,
                    'message' => 'Password reset link sent to your email',
                ]);
            }

            // Handle other Password status responses
            $message = match ($status) {
                Password::INVALID_USER    => 'We could not find a user with that email address.',
                Password::RESET_THROTTLED => 'Please wait before requesting another password reset.',
                default                   => 'Unable to send password reset link. Please try again later.'
            };

            return response()->json([
                'success' => false,
                'message' => $message,
            ], 400);

        } catch (\Illuminate\Validation\ValidationException $e) {
            // Handle validation exceptions specifically
            return response()->json([
                'success' => false,
                'message' => 'Validation error occurred',
                'errors'  => $e->errors(),
            ], 422);

        } catch (\Exception $e) {
            // Log the error for debugging
            \Log::error('Password reset request failed: ' . $e->getMessage(), [
                'email' => $request->email ?? 'N/A',
                'error' => $e->getTraceAsString(),
            ]);

            // Return generic error message to user (don't expose internal errors)
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing your request. Please try again later.',
            ], 500);
        }
    }

    /**
     * Reset password
     */
    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'token'    => 'required|string',
            'email'    => 'required|string|email|exists:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return response()->json([
                'success' => true,
                'message' => 'Password reset successfully',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Unable to reset password',
        ], 400);
    }

    /**
     * Refresh token
     */
    public function refresh(Request $request)
    {
        $user = $request->user();
        $user->token()->revoke();

        $token = $user->createToken('auth_token')->accessToken;

        return response()->json([
            'success' => true,
            'data'    => [
                'access_token' => $token,
                'token_type'   => 'Bearer',
            ],
        ]);
    }
}
