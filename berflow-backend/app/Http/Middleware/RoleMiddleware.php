<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if (! in_array(strtolower($user->type), array_map('strtolower', $roles))) {
            abort(403, 'Unauthorized.');
        }
        // if ($user->type === 'Hospital') {
        //     $routeName = $request->route()->getName();

        //     $module             = explode('.', $routeName)[1];
        //     $requiredPermission = "hospital-{$module}";

        //     if (! $user->can($requiredPermission)) {
        //         abort(403, 'You lack permissions for this module.');
        //     }
        // }
        return $next($request);
    }
}
