<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class TeamController extends Controller
{
	/**
	 * Display a listing of the resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function index()
	{
		$team = User::whereIn('role', [1, 2])->get();
		return view('admin.team', compact('team'));
	}

	/**
	 * Show the form for creating a new resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function create()
	{
		//
	}

	/**
	 * Store a newly created resource in storage.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @return \Illuminate\Http\Response
	 */
	public function store(Request $request)
	{
		$request->validate([
			'name' => ['required', 'string', 'max:255'],
			'email' => [
				'required',
				'string',
				'email',
				'max:255',
				'unique:users',
			],
			'password' => ['required', Rules\Password::defaults()],
			'role' => ['required'],
			'contact' => ['required'],
		]);
		//		if ($image = $request->file('image')) {
		//			$destinationPath = 'image/admin';
		//			$profileImage =
		//				$request->name . '.' . $image->getClientOriginalExtension();
		//
		//			$image->move($destinationPath, $profileImage);
		//		}

		$user = User::create([
			'name' => $request->name,
			'email' => $request->email,
			'role' => $request->role,
			'contact' => $request->contact,
			'password' => Hash::make($request->password),
		]);

		return redirect(route('team.index'))->with(
			'success',
			'User Added Successfully'
		);
	}

	/**
	 * Display the specified resource.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function show($id)
	{
		//
	}

	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function edit($id)
	{
		//
	}

	/**
	 * Update the specified resource in storage.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function update(Request $request, User $team)
	{
		if ($request->password == null) {
			$team->update([
				'name' => $request->name,
				'email' => $request->email,
				'role' => $request->role,
				'contact' => $request->contact,
			]);
		} else {
			$team->update([
				'name' => $request->name,
				'email' => $request->email,
				'role' => $request->role,
				'contact' => $request->contact,
				'password' => Hash::make($request->password),
			]);
		}
		return redirect(route('team.index'))->with(
			'success',
			'User Updated Successfully'
		);
	}

	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function destroy(User $team)
	{
		$team->delete();
		return redirect()
			->route('team.index')
			->with('fail', 'Deleted Successfully');
	}

	public function statusChange1(Request $request)
	{
		$user = User::find($request->user_id);
		$user->status = $request->status;
		$user->save();

		return response()->json([
			'success' => 'User status change successfully.',
		]);
	}
}
