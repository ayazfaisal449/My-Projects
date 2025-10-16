<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckUser
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = auth()->user();

            // Map user types to their dashboard route names
            $dashboardRoutes = [
                'Admin'         => 'admin.dashboard',
                'Owner'         => 'owner.dashboard',
                'Pharmacy'      => 'pharmacy.dashboard',
                'Doctor'        => 'doctor.profile.view',
                'Patient'       => 'patient.dashboard',
                'Hospital'      => 'hospital.dashboard',
                'Lab'           => 'lab.prescription.view',
                'Doctor Nurse'  => 'doctor_nurse.dashboard',
                'Hospital Nurse'=> 'hospital_nurse.dashboard',
                'Doctor User'   => 'doctor_user.dashboard',
                'Hospital User' => 'hospital_user.dashboard',
            ];

            if (! array_key_exists($user->type, $dashboardRoutes)) {
                abort(404); // Unknown user type
            }

            $dashboardRoute = $dashboardRoutes[$user->type];

            // Redirect only if not already on their dashboard route
            if (! $request->routeIs($dashboardRoute)) {
                return redirect()->route($dashboardRoute);
            }

            return $next($request);
        }

        return redirect()->route('login');
    }
}
