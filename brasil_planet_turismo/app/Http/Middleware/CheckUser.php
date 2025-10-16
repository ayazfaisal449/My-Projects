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
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            if (auth()->user()->type == 'Admin') {
                $user_view = 'admin.dashboard';
            } elseif (auth()->user()->type == 'Supplier') {
                $user_view = 'supplier.service.index';
            } else {
                abort(404);
            }

            return redirect()->route($user_view);
        }

        return redirect()->route('login');
    }
}
