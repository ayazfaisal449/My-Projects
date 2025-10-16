<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     * @throws ValidationException
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        /* Check User Type */
        if (auth()->user()->type == 'Super Admin')
            $user_route = 'admin.dashboard';
        elseif (auth()->user()->type == 'Agent')
            $user_route = 'agent.dashboard';
        else
            abort(404);

        return redirect()->intended(route($user_route, absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        if (auth()->user()->type == 'Super Admin')
            $user_route = 'admin.login';
        elseif (auth()->user()->type == 'Agent')
            $user_route = 'agent.login';
        else
            $user_route = 'admin.login';

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route($user_route);
    }
}
