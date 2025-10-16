<?php

namespace App\Http\Controllers\APIs\Auth;

use Exception;
use Carbon\Carbon;
use App\Models\User;
use App\Models\UserDetail;
use App\Helpers\FileUpload;
use App\Models\SocialLogin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\APIs\BaseController;
use App\Http\Resources\AuthenticationResource;

class AuthController extends BaseController
{
    /**
     * Login api for Agent, Driver
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function loginUser(Request $request): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:Agent,Driver|max:255',
            'email' => 'required',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            Log::info('Login user validation error', ['Error' => $validator->errors()]);
            return $this->sendError('Validation error.', $validator->errors(), 422);
        }

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $user = Auth::user();
            if ($user->type == $request->type) {

                $user['token'] = $user->createToken('auth-token')->accessToken;

                Log::info('User login successfully', ['Email' => $request->email]);
                return $this->sendResponse(new AuthenticationResource($user), 'User login successfully.');
            } else {
                Log::info('Unable to login', ['Email' => $request->email]);
                return $this->sendError('Unable to login the user, please check your credentials.', ['error' => 'Unauthorised'], 401);
            }
        } else {
            Log::info('Unable to login the user', ['Email' => $request->email]);
            return $this->sendError('Unable to login the user, please check your credentials.', ['error' => 'Unauthorised'], 401);
        }
    }

    public function loginUserSocial(Request $request): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:Agent,Driver|max:255',
            'provider' => 'required|in:Apple,Facebook,Google,Email|max:255',
            'provider_id' => 'required|max:255',
        ]);

        if ($validator->fails()) {
            Log::info('Social login user validation error', ['Error' => $validator->errors()]);
            return $this->sendError('Validation error.', $validator->errors(), 422);
        }

        $type = $request->type ?? null;
        $socialLogin = SocialLogin::where('provider', $request->provider)
            ->where('provider_id', $request->provider_id)
            ->whereHas('userInfo', function ($query) use ($type) {
                $query->where('type', $type);
            })
            ->with('userInfo')
            ->first();

        if ($socialLogin != null) {
            $user = $socialLogin->userInfo ?? null;
            $user['token'] = $user->createToken('auth-token')->accessToken;

            Log::info('User login successfully', ['Provider' => $request->provider ?? null]);

            return $this->sendResponse(new AuthenticationResource($user), 'User login successfully.');
        } else {
            Log::info('Unable to login the user', ['Email' => $request->email]);
            return $this->sendError('Your account not found, please register your account first.', ['error' => 'Unauthorised'], 401);
        }
    }

    /**
     * Register api for User
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function registerUser(Request $request): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:Agent,Driver|max:255',
            'first_name' => 'required|max:255',
            'user_name' => 'unique:users|max:255',
            'email' => 'required|email|unique:users,email',
            'image' => 'nullable|image|mimes:jpeg,png,gif,svg',
            'password' => 'required|min:8',
            'password_confirmation' => 'required|min:8|same:password',
        ]);

        // Add conditional validation for 'ssn' if 'type' is 'Driver'
        $validator->sometimes('ssn', 'required|min:9|max:9', function ($input) {
            return $input->type === 'Driver';
        });
        $validator->sometimes('dob', 'required', function ($input) {
            return $input->type === 'Driver';
        });
        $validator->sometimes('last_name', 'required|max:255', function ($input) {
            return $input->type === 'Driver';
        });

        if ($validator->fails()) {
            Log::info('Register user validation error', ['Error' => $validator->errors()]);
            return $this->sendError('Validation error.', $validator->errors(), 422);
        }

        try {

            // === VERIFY IDENTITY ===
            if ($request->type == 'Driver') {
                // === STEP 1: Call Create User API ===
                $createUserPayload = [
                    'firstName' => $request->first_name,
                    'lastName' => $request->last_name,
                    'dob' => $request->dob,
                    'email' => $request->email,
                    'phone' => $request->phone_number ?? null,
                    'ssn' => $request->type === 'Driver' ? $request->ssn : null,
                ];
                $authHeaders = [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . env('AUTHENTICATE_API_KEY'),
                    'Content-Type' => 'application/json',
                ];

                $createUserResponse = Http::withHeaders($authHeaders)
                ->post('https://api-v3.authenticating.com/user/create', $createUserPayload);

                if ($createUserResponse->failed()) {
                    Log::error('Create User API failed', ['response' => $createUserResponse->json()]);
                    return $this->sendError('Failed to create user with identity provider.', $createUserResponse->json(), 422);
                }

                $userAccessCode = $createUserResponse->json('userAccessCode');

                // === STEP 2: Submit User Consent ===
                $consentPayload = [
                    'userAccessCode' => $userAccessCode,
                    'isBackgroundDisclosureAccepted' => true,
                    'GLBPurposeAndDPPAPurpose' => true,
                    'FCRAPurpose' => true,
                    'fullName' => $request->first_name . ' ' . $request->last_name,
                ];

                $consentResponse = Http::withHeaders($authHeaders)
                ->post('https://api-v3.authenticating.com/user/consent', $consentPayload);
                if ($consentResponse->failed()) {
                    Log::error('Submit Consent API failed', ['response' => $consentResponse->json()]);
                    return $this->sendError('Failed to submit user consent.', $consentResponse->json(), 422);
                }

                // === STEP 3: Verify Identity ===
                $verifyResponse = Http::withHeaders($authHeaders)
                ->post('https://api-v3.authenticating.com/identity/verify', [
                    'userAccessCode' => $userAccessCode
                ]);

                if ($verifyResponse->failed() || !$verifyResponse->json('success')) {
                    Log::warning('Identity verification failed', ['response' => $verifyResponse->json()]);
                    return $this->sendError('Identity verification failed. Please try again or contact support.', $verifyResponse->json(), 422);
                }

                // === STEP 4: Get Test Result & Check Criminal Record ===
                $getTestResultResponse = Http::withHeaders($authHeaders)
                ->post('https://api-v3.authenticating.com/user/getTestResult', [
                    'userAccessCode' => $userAccessCode
                ]);

                if ($getTestResultResponse->failed()) {
                    Log::error('Get Test Result API failed', ['response' => $getTestResultResponse->json()]);
                    return $this->sendError('Failed to retrieve background check results.', $getTestResultResponse->json(), 422);
                }

                $hasCriminalRecord = $getTestResultResponse->json('backgroundCheck.hasCriminalRecord');

                // Handle null or missing backgroundCheck response
                if (is_null($hasCriminalRecord)) {
                    Log::warning('Background check result is still pending or not available.', ['userAccessCode' => $userAccessCode]);
                    return $this->sendError('Background check is still processing. Please try again later.', [], 422);
                }

                // Block user if they have a criminal record
                if ($hasCriminalRecord === true) {
                    Log::info('User has criminal record, registration denied.', ['userAccessCode' => $userAccessCode]);
                    return $this->sendError('Registration failed due to criminal background record.', [], 422);
                }
            }
            
            // === END (Identity check passed) ===

            DB::beginTransaction();

            $profile_image = null;
            if ($image = $request->file('image')) {
                $profile_image = FileUpload::FileUpload($image, "profile-images");
            }

            $registerUser = new User;
            $registerUser->first_name = $request->first_name ?? null;
            $registerUser->last_name = $request->last_name ?? null;
            $registerUser->user_name = $request->user_name ?? null;
            $registerUser->email = $request->email ?? null;
            $registerUser->type = $request->type ?? null;
            $registerUser->password = $request->password ? Hash::make($request->password) : null;
            $registerUser->save();

            $registerUserDetail = new UserDetail;
            $registerUserDetail->user_id = $registerUser->id ?? null;
            $registerUserDetail->phone_number = $request->phone_number ?? null;
            $registerUserDetail->company_name = $request->type == 'Agent' ? $request->company_name ?? null : null;
            $registerUserDetail->drivers_license_no = $request->type == 'Driver' ? $request->drivers_license_no ?? null : null;
            $registerUserDetail->ssn = $request->type == 'Driver' ? $request->ssn ?? null : null;
            $registerUserDetail->dob = $request->dob ?? null;
            $registerUserDetail->profile = $profile_image;
            $registerUserDetail->save();


            $registerUserInfo = User::where('id', $registerUser->id)->with('userDetailInfo')->first();
            $registerUserInfo['token'] = $registerUser->createToken('auth-token')->accessToken;
            DB::commit();

            Log::info('User register successfully', ['Email' => $request->email]);
            return $this->sendResponse(new AuthenticationResource($registerUserInfo), 'User register successfully.');
        } catch (Exception $e) {
            DB::rollBack();
            Log::info('Unable to register the user.', ['Error' => $e->getMessage()]);
            return $this->sendError('Unable to register the user. Please try again later.', $e->getMessage(), 422);
        }
    }

    public function registerUserSocial(Request $request): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:Agent,Driver|max:255',
            'first_name' => 'required|max:255',
            'user_name' => 'unique:users|max:255',
            'email' => 'required|email|unique:users,email',
            'provider' => 'required|in:Apple,Facebook,Google,Email|max:255',
            'provider_id' => 'required|max:255',
        ]);

        if ($validator->fails()) {
            Log::info('Register user social validation error', ['Error' => $validator->errors()]);
            return $this->sendError('Validation error.', $validator->errors(), 422);
        }
        try {

            if (
                SocialLogin::where('provider', $request->provider)
                    ->where('provider_id', $request->provider_id)
                    ->whereHas('userInfo', function ($query) {
                        $query->whereIn('type', ['Agent', 'Driver']);
                    })
                    ->with('userInfo')
                    ->first()
            ) {
                Log::info('Register user social login already exist', ['Error' => 'already exist']);
                return $this->sendError('User already exist in the system.', [], 422);
            } else {
                $registerUser = new User;
                $registerUser->first_name = $request->first_name ?? null;
                $registerUser->email = $request->email ?? null;
                $registerUser->type = $request->type ?? null;
                $registerUser->save();

                $registerUserSocialInfo = new SocialLogin;
                $registerUserSocialInfo->user_id = $registerUser->id ?? null;
                $registerUserSocialInfo->provider = $request->provider ?? null;
                $registerUserSocialInfo->provider_id = $request->provider_id ?? null;
                $registerUserSocialInfo->save();

                $registerUser['token'] = $registerUser->createToken('auth-token')->accessToken;
            }

            Log::info('User register successfully', ['Social' => 'Register']);
            return $this->sendResponse(new AuthenticationResource($registerUser), 'User register successfully.');
        } catch (Exception $e) {
            Log::info('Unable to register the user.', ['Error' => $e->getMessage()]);
            return $this->sendError('Unable to register the user. Please try again later.', $e->getMessage(), 422);
        }
    }

    public function socialInfo(Request $request): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:Agent,Driver|max:255',
            /*'first_name' => 'required|max:255',
            'user_name' => 'unique:users|max:255',
            'email' => 'required|email',*/
            'provider' => 'required|in:Apple,Facebook,Google,Email|max:255',
            'provider_id' => 'required|max:255',
        ]);

        if ($validator->fails()) {
            Log::info('Social user validation error', ['Error' => $validator->errors()]);
            return $this->sendError('Validation error.', $validator->errors(), 422);
        }
        try {

            if (
                $socialLoginInfo = SocialLogin::where('provider', $request->provider)
                    ->where('provider_id', $request->provider_id)
                    ->whereHas('userInfo', function ($query) {
                        $query->whereIn('type', ['Agent', 'Driver']);
                    })
                    ->with('userInfo')
                    ->first()
            ) {
                $socialInfo = User::find($socialLoginInfo->user_id ?? null);
                $socialInfo['token'] = $socialInfo->createToken('auth-token')->accessToken;
                $message = 'User login successfully.';
                Log::info('User login successfully', ['Social' => 'Register']);
            } else {
                $registerUser = new User;
                $registerUser->first_name = $request->first_name ?? null;
                $registerUser->email = $request->email ?? null;
                $registerUser->type = $request->type ?? null;
                $registerUser->save();

                $registerUserSocialInfo = new SocialLogin;
                $registerUserSocialInfo->user_id = $registerUser->id ?? null;
                $registerUserSocialInfo->provider = $request->provider ?? null;
                $registerUserSocialInfo->provider_id = $request->provider_id ?? null;
                $registerUserSocialInfo->save();

                $socialInfo = $registerUser;
                $socialInfo['token'] = $registerUser->createToken('auth-token')->accessToken;
                $message = 'User register successfully.';
                Log::info('User register successfully', ['Social' => 'Register']);
            }

            return $this->sendResponse(new AuthenticationResource($socialInfo), $message);
        } catch (Exception $e) {
            Log::info('Unable to get the user info.', ['Error' => $e->getMessage()]);
            return $this->sendError('Unable to get the user info. Please try again later.', $e->getMessage(), 422);
        }
    }

    /**
     * Forget Password api for Agent, Driver
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function forgetPassword(Request $request): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:Agent,Driver|max:255',
            'email' => 'required',
        ]);

        if ($validator->fails()) {
            Log::info('Forget Password validation error', ['Error' => $validator->errors()]);
            return $this->sendError('Validation error.', $validator->errors(), 422);
        }

        try {
            if ($user = User::where('email', $request->email)->where('type', $request->type)->first()) {
                $generated_token = $this->generateUniqueCode();

                //Forget Password Token
                DB::table('password_reset_tokens')->updateOrInsert(
                    ['email' => $user->email],
                    [
                        'token' => $generated_token,
                        'created_at' => Carbon::now(),
                    ]
                );

                $email = $user->email ?? null;
                $data = [
                    'name' => $user->full_name ?? '',
                    'token' => $generated_token,
                ];

                Mail::send('emailTemplate.forgetPassword', $data, function ($message) use ($email) {
                    $message->to($email)
                        ->subject("Reset Password Notification");
                });

                Log::info('Forget password token generated successfully', ['Email' => $request->email]);
                $response = [
                    'message' => 'Successfully send the email, please check your email and enter the 6 digit code.',
                ];
                return response()->json($response, 200);

            } else {
                Log::info('Unable to send forget password email to user', ['Email' => $request->email]);
                $response = [
                    'message' => 'No account with that email.',
                ];
                return response()->json($response, 201);
            }
        } catch (Exception $e) {
            Log::info('Unable to send forget password email to user.', ['Error' => $e->getMessage()]);
            return $this->sendError('Unable to send forget password email to user. Please try again later.', $e->getMessage(), 422);
        }
    }

    /**
     * Token Verification api for Agent, Driver
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function tokenVerification(Request $request): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'token' => 'required',
        ]);

        if ($validator->fails()) {
            Log::info('Forget Password token validation error', ['Error' => $validator->errors()]);
            return $this->sendError('Validation error.', $validator->errors(), 422);
        }

        try {
            if ($record = DB::table('password_reset_tokens')->where('token', $request->token)->first()) {

                // Check if the token matches and is not expired
                if (Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
                    Log::info('The token has expired', ['Token' => $request->token]);
                    $response = [
                        'message' => 'The token has expired. Please submit a new request to reset your password.',
                    ];

                    return response()->json($response, 201);
                } else {
                    Log::info('Forget password token verified successfully', ['Token' => $request->token]);
                    $response = [
                        'message' => 'Successfully verified the forget password token.',
                    ];

                    return response()->json($response, 200);
                }
            } else {
                Log::info('Unable to verify the forget password token.', ['Token' => $request->token]);
                $response = [
                    'message' => 'Unable to verify the forget password token. Please try again later.',
                ];

                return response()->json($response, 422);
            }
        } catch (Exception $e) {
            Log::info('Unable to verify the forget password token.', ['Error' => $e->getMessage()]);
            return $this->sendError('Unable to verify the forget password token. Please try again later.', $e->getMessage(), 422);
        }
    }

    /**
     * Reset Password api for Agent, Driver
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function resetPassword(Request $request): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'token' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            Log::info('Rest password validation error', ['Error' => $validator->errors()]);
            return $this->sendError('Validation error.', $validator->errors(), 422);
        }

        try {
            if ($record = DB::table('password_reset_tokens')->where('token', $request->token)->first()) {

                // Check if the token matches and is not expired
                if (Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
                    Log::info('The token has expired', ['Token' => $request->token]);
                    $response = [
                        'message' => 'The token has expired. Please submit a new request to reset your password.',
                    ];

                    return response()->json($response, 201);
                } else {
                    $changePassword = User::where('email', $record->email)->first();
                    $changePassword->password = bcrypt($request->password);
                    $changePassword->save();

                    DB::table('password_reset_tokens')->where('token', $request->token)->delete(); //Remove Token

                    Log::info('Successfully update the password', ['Password' => 'Updated Password']);
                    $response = [
                        'message' => 'Successfully update the password.',
                    ];

                    return response()->json($response, 200);
                }
            } else {
                Log::info('Unable to verify the forget password token.', ['Token' => $request->token]);
                $response = [
                    'message' => 'Unable to verify the forget password token. Please try again later.',
                ];

                return response()->json($response, 422);
            }
        } catch (Exception $e) {
            Log::info('Unable to update the user password', ['Error' => $e->getMessage()]);
            return $this->sendError('Unable to update the user password. Please try again later.', $e->getMessage(), 404);
        }
    }

    /**
     * Logout api for Agent, Driver
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function logoutUser(Request $request): \Illuminate\Http\JsonResponse
    {
        if (Auth::check()) {
            Log::info('User logout successfully', ['Email' => auth()->user()->email ?? '']);

            auth()->user()->token()->revoke();
            return $this->sendResponse([], 'User logout successfully.');
        } else {
            Log::info('Session already destroyed', ['Email' => 'Session destroyed']);
            return $this->sendResponse([], 'User session already destroyed.');
        }
    }

    function generateUniqueCode(): string
    {
        $maxAttempts = 10; // Set a maximum number of attempts to avoid potential infinite loops

        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
            $uniqueCode = str_pad(mt_rand(1, 999999), 6, '0', STR_PAD_LEFT); // Generate a random 6-digit code

            // Check if the generated code already exists in the database
            $existsInDatabase = DB::table('password_reset_tokens')->where('token', $uniqueCode)->exists();

            if (!$existsInDatabase) {
                return $uniqueCode; // Return the unique code if it doesn't exist in the database
            }
        }

        // Handle the case where a unique code couldn't be generated after the maximum attempts
        throw new Exception('Unable to generate a unique code after maximum attempts.');
    }
}
