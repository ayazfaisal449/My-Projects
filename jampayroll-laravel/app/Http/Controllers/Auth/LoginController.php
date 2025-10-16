<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\InitS;
use App\Enums\RoleEnum;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    // protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    protected function credentials(Request $request)
    {
        return [
            'email' => $request->input('email'),
            'password' => $request->input('password'),
            'verify' => '1', 
        ];
    }

    public function redirectPath() {
        $user = auth()->user();
        if ($user->hasRole(RoleEnum::EMPLOYEE->value)) {
            return '/employee/dashboard';
        } elseif ($user->hasRole(RoleEnum::ADMIN->value)) {
            return '/dashboard';
        } else {
            return InitS::redirectTo();
        }
    }
}
