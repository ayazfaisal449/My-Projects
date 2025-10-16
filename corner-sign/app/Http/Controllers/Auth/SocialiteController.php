<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Models\UserDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;

class SocialiteController extends Controller
{
    public function redirect($provider)
    {
        try {
            return Socialite::driver($provider)->redirect();
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return back()->with('error', 'Unable to login with ' . $provider);
        }
    }
    
    public function callback($provider)
    {
        try {
            DB::beginTransaction();

            // Get user info from social provider
            $socialUser = Socialite::driver($provider)->stateless()->user();

            // Handle Apple quirks
            $socialId   = $socialUser->getId();
            $socialName = $socialUser->getName() ?? 'Apple User';
            $socialEmail = $socialUser->getEmail();

            // Sometimes Apple doesn’t send email again, so fallback
            if (!$socialEmail) {
                // If user already exists with provider_id, get email from DB
                $existing = User::where('provider', 'apple')
                                ->where('provider_id', $socialId)
                                ->first();
                $socialEmail = $existing ? $existing->email : $socialId.'@appleuser.com'; 
            }

            // Check if user already exists by email
            $user = User::where('provider_id', $socialId)
                ->orWhere('email', $socialEmail)
                ->first();

            if (!$user) {
                //---User Login Info---\\
                $user = new User;
                $user->first_name = $socialName ?? null; 
                $user->last_name = null; 
                $user->email = $socialEmail;
                $user->user_name = explode('@', $socialEmail)[0]; 
                $user->type = 'Agent';
                $user->provider = $provider;
                $user->provider_id = $socialId;
                $user->password = Hash::make(uniqid()); // Random password since user is social
                $user->save();

                //---User Detail---\\
                $userDetail = new UserDetail;
                $userDetail->user_id = $user->id;
                $userDetail->phone_number = null; 
                $userDetail->profile = $socialUser->getAvatar(); // Profile image from Google/Facebook
                $userDetail->image_upload_by = 'thirdparty';
                $userDetail->save();
            }

            // Log the user in
            Auth::login($user);

            // Decide redirect route
            $user_route = $user->type == 'Agent' ? 'agent.dashboard' : 'agent.login';

            DB::commit();
            return redirect()->route($user_route)->with('success', 'You are logged in successfully using ' . ucfirst($provider));
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            DB::rollBack();
            return redirect()->route('login')->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }
}
