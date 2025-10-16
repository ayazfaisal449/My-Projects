<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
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
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name'  => ['required', 'string', 'max:255'],
            'role'       => ['required', 'string', 'in:Admin,Owner,Pharmacy,Doctor,Patient'],
            'email'      => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password'   => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'type'       => $request->role,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
        ]);

        $user->assignRole(strtolower($request->role));

        event(new Registered($user));
        switch (strtolower($request->role)) {
            case 'admin':
                $user->admin()->create();
                break;
            case 'owner':
                $user->owner()->create();
                break;
            case 'pharmacy':
                $user->pharmacy()->create();
                break;
            case 'doctor':
                $user->doctor()->create();
                break;
            case 'patient':
                $user->patient()->create();
                break;
            case 'hospital':
                $user->hospital()->create();
                break;
        }

        Auth::login($user);
        // Redirect to the appropriate dashboard based on user type
        $dashboardRoutes = [
            'Owner'    => 'owner.dashboard',
            'Pharmacy' => 'pharmacy.dashboard',
            'Doctor'   => 'doctor.profile.view',
            // 'Doctor'   => 'doctor.subscription',   //route and view is created for subscription
            'Patient'  => 'patient.profile.create',
        ];

        $dashboardRoute = $dashboardRoutes[$user->type] ?? 'dashboard';

        return redirect()->route($dashboardRoute);

        // return redirect(route('dashboard', absolute: false));
    }
}
