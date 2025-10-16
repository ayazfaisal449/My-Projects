<?php

namespace App\Http\Controllers\Api\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\Auth\LoginResource;
use App\Http\Requests\Api\Auth\LoginRequest;

class LoginController extends Controller
{
    
    public function store(LoginRequest $request): LoginResource
    {
        try {
            $validated = $request->validated();
            $validated['verify'] = '1';
    
            if (!Auth::attempt($validated)) {
                return LoginResource::make(null)
                ->additional([
                    'success' => false,
                    'message' => 'Email or Password is incorrect',
                ]);
            }

            $user = Auth::user();
            $token = $user->createToken('SPA_TOKEN')->plainTextToken;
    
            return LoginResource::make($user)
            ->additional([
                'success' => true,
                'message' => 'User login successfully',
                'token' => $token,
            ]);
        } catch (\Exception $e) {
            return LoginResource::make(null)
                ->additional([
                    'success' => false,
                    'message' => 'Something went wrong. Please try again later.',
                ]);
        }
    }

    public function logout(Request $request): LoginResource
    {
        try {
            $request->user()->currentAccessToken()->delete();
            return LoginResource::make(null)
            ->additional([
                    'success' => true,
                    'message' => 'User logout successfully',
                ]);
        } catch (\Exception $e) {
            return LoginResource::make(null)
                ->additional([
                    'success' => false,
                    'message' => 'Something went wrong. Please try again later.',
                ]);
        }
    }
}
