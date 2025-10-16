<?php

namespace App\Http\Middleware;

use App\events\SetNotification;
use App\Models\IpHistory;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string|null  ...$guards
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                // return redirect(RouteServiceProvider::HOME);
                if (Auth::user()->status == 0) {

                    Auth::guard('web')->logout();

                    return back()->withErrors(['block_error', 'This user is blocked , please contact with management !!']);
                }
                if (Auth::user()->hasRole('Admin')) {
                    $home = 'admin/dashboard';
                } elseif (Auth::user()->hasRole('Case Manager')) {
                    $home = 'casemanager/dashboard';
                } elseif (Auth::user()->hasRole('Client')) {
                    $checkonboard = Auth::user();
                    if ($checkonboard->is_paid != 1) {
                        Auth::guard('web')->logout();
                        if ($checkonboard->package_id) {
                            return redirect('/client/package/' . base64_encode($checkonboard->id) . '?id=' . $checkonboard->package_id);
                        } else {

                            return redirect('/client/package/' . base64_encode($checkonboard->id));
                        }
                    } else {
                        if ($checkonboard->onboarding_completed_steps >= 1) {
                            $home = 'client/dashboard';
                        } else {
                            $home = 'client/onboarding';
                        }
                    }
                } elseif (Auth::user()->hasRole('Advisor')) {
                    $home = 'advisor/dashboard';
                } elseif (Auth::user()->hasRole('Attorney')) {
                    $home = 'attorney/dashboard';
                }
                // Use the $home variable to redirect
                return redirect()->intended($home);
            }
        }

        return $next($request);
    }
}
