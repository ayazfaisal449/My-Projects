<?php
namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Auth\LoginRequest;
use App\Http\Requests\Api\Auth\RegisterRequest;
use App\Http\Resources\Auth\UserResource;
use App\Models\User;
use App\Models\UserBusinessInformation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        try {
            DB::beginTransaction();

            $user = User::create([
                'first_name' => $request->first_name,
                'last_name'  => $request->last_name,
                'email'      => $request->email,
                'phone'      => $request->phone,
                'password'   => Hash::make($request->password),
                'status'     => 'pending',
            ]);

            $user->assignRole('client');

            if ($request->has('business_name')) {
                UserBusinessInformation::create([
                    'user_id'       => $user->id,
                    'business_name' => $request->business_name,
                    'type'          => $request->business_type,
                    'address'       => $request->address,
                    'city'          => $request->city,
                    'state'         => $request->state,
                    'zip_code'      => $request->zip_code,
                    'country'       => $request->country,
                ]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Registration successful',
                'data'    => new UserResource($user->load('businessInformation')),
                'token'   => $user->createToken('auth-token')->plainTextToken,
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Registration failed',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function login(LoginRequest $request)
    {
        $throttleKey = Str::lower($request->email) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return response()->json([
                'message' => "Too many login attempts. Try again in {$seconds} seconds.",
            ], 429);
        }

        $user = User::with('businessInformation')
            ->where('email', $request->email)
            ->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            RateLimiter::hit($throttleKey);
            return response()->json([
                'message' => 'Invalid credentials',
            ], 401);
        }

        if ($user->status === 'inactive') {
            return response()->json([
                'message' => 'Account is not active',
            ], 403);
        }

        RateLimiter::clear($throttleKey);

        return response()->json([
            'message' => 'Login successful',
            'data'    => new UserResource($user),
            'token'   => $user->createToken('auth-token')->plainTextToken,
        ]);
    }

    public function logout()
    {
        auth()->user()->tokens()->delete();
        return response()->json([
            'message' => 'Logged out successfully',
        ]);
    }
}
