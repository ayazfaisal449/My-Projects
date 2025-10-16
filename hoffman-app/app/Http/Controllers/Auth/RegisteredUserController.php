<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Ranks;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
	/**
	 * Display the registration view.
	 *
	 * @return \Illuminate\View\View
	 */
	public function create()
	{
		$ranks = Ranks::all();
		$department = Department::all();
		return view('auth.register', compact('ranks', 'department'));
	}

	/**
	 * Handle an incoming registration request.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @return \Illuminate\Http\RedirectResponse
	 *
	 * @throws \Illuminate\Validation\ValidationException
	 */
	public function store(Request $request)
	{
		$request->validate([
			'first_name' => ['required', 'string', 'max:255'],
			'last_name' => ['required', 'string', 'max:255'],
			'rank_id' => ['required'],
			'zip_code' => ['required'],
			'state' => ['required'],
			'city' => ['required'],
			'contact' => ['required'],
			'email' => [
				'required',
				'string',
				'email',
				'max:255',
				'unique:users',
			],
			'password' => ['required', Rules\Password::defaults()],
		]);
		$name = $request->first_name . ' ' . $request->last_name;
		//		if ($image = $request->file('image')) {
		//			$destinationPath = 'image/client';
		//			$profileImage =
		//				$request->first_name .
		//				'.' .
		//				$image->getClientOriginalExtension();
		//			$image->move($destinationPath, $profileImage);
		//		}
		$user = User::create([
			'name' => $name,
			'email' => $request->email,
			'zip_code' => $request->zip_code,
			'state' => $request->state,
			'city' => $request->city,
			'contact' => $request->contact,
			'rank_id' => $request->rank_id,
			'role' => 3,
			'type' => 1,
			'status' => 1,
			'password' => Hash::make($request->password),
		]);

		event(new Registered($user));

		Auth::login($user);

		return redirect(RouteServiceProvider::HOME);
	}
}
