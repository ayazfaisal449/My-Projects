<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckUser
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        $role = $user->getRoleNames()->first();

        // Role-to-dashboard route mapping
        $dashboardRoutes = [
            'admin'  => 'admin.dashboard.index',
            'client' => 'client.dashboard.index',
        ];

        if (! $role || ! array_key_exists($role, $dashboardRoutes)) {
            abort(404); // Unknown role
        }

        // Special logic for client status
        if ($role === 'client') {
            if ($user->status === 'inactive') {
                Auth::logout();
                return redirect()->route('login')->withErrors([
                    'email' => 'Your account is inactive. Please contact support.',
                ]);
            }

            if ($user->status === 'pending' && ! $request->routeIs('client.profile.view')) {
                return redirect()->route('client.profile.view')
                    ->with('warning', 'Your account is under review. Only your profile is accessible.');
            }
        }

        // Redirect to dashboard if accessing root URL
        if ($request->is('/')) {
            return redirect()->route($dashboardRoutes[$role]);
        }

        return $next($request);
    }
}
