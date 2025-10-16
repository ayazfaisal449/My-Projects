<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\View\View;
use App\Models\UserDetail;
use App\Helpers\FileUpload;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\RedirectResponse;
use Illuminate\Auth\Events\Registered;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);



        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }

    public function signUpSave(Request $request): RedirectResponse
    {
        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'image' => 'nullable|image|mimes:jpeg,png,gif,svg',
            'email' => ['required', 'string', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);
        try {
            DB::beginTransaction();
            $first_name = $request->first_name ?? null;
            $last_name = $request->last_name ?? null;
            $email = $request->email ?? null;
            $user_name = $request->user_name ?? null;
            $phone_number = $request->phone_number ?? null;
            $password = $request->password ?? null;

            $profile_image = null;
            if ($image = $request->file('image')) {
                $profile_image = FileUpload::FileUpload($image, "profile-images");
            }

            //---User Login Info---\\
            $userInfo = new User;
            $userInfo->first_name = $first_name;
            $userInfo->last_name = $last_name;
            $userInfo->email = $email;
            $userInfo->user_name = $user_name;
            $userInfo->type = 'Agent';
            $userInfo->password = Hash::make($password);
            $userInfo->save();

            //---User Detail---\\
            $userDetail = new UserDetail;
            $userDetail->user_id = $userInfo->id ?? null;
            $userDetail->phone_number = $phone_number;
            $userDetail->profile = $profile_image;
            $userDetail->save();


            Auth::login($userInfo);

            if (auth()->user()->type == 'Agent')
                $user_route = 'agent.dashboard';
            else {
                Auth::logout(); // Log the user out
                $user_route = 'agent.login';
            }

            DB::commit();
            Log::info('Successfully complete the signup for new user', ['message' => 'success']);
            return redirect()->route($user_route)->with('success', 'Your account has been registered successfully, Please complete your profile.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::info('The system is unable to signup the new user now. Please try again later.', ['message' => $e->getMessage(), 'error' => $e]);
            return redirect()->back()->with('error', 'The system is unable to signup the new user now. Please try again later.');
        }
    }
}
