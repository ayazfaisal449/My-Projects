<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserBusinessInformation;
use App\Notifications\NewClientRegistered;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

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
    public function store(Request $request)
    {
        $request->validate([
            'first_name'    => ['required', 'string', 'max:255'],
            'last_name'     => ['required', 'string', 'max:255'],
            'email'         => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone'         => ['nullable', 'string', 'max:20'],
            'username'      => ['nullable', 'string', 'max:255', 'unique:users'],
            'password'      => ['required', 'confirmed', Rules\Password::defaults()],

            // Business information validation
            'business_name' => ['required', 'string', 'max:255'],
            'business_type' => ['required', 'string', 'max:255'],
            'address'       => ['required', 'string', 'max:255'],
            'city'          => ['required', 'string', 'max:255'],
            'state'         => ['required', 'string', 'max:255'],
            'zip_code'      => ['required', 'string', 'max:20'],
            'country'       => ['required', 'string', 'max:255'],
        ]);

        $user = User::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'username'   => $request->username,
            'password'   => Hash::make($request->password),
        ]);
        $user->assignRole('client'); // Assign the 'client' role to the user

        // Create business information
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

        event(new Registered($user));
        $admins = User::role('admin')->get();
        Notification::send($admins, new NewClientRegistered($user));
        Auth::login($user);
        $dashboardRoutes = [
            'client' => 'client.dashboard.index',
        ];
        $dashboardRoute = $dashboardRoutes['client'] ?? 'dashboard';
        return redirect()->route($dashboardRoute);

    }
}
