<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Ranks;
use App\Models\User;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class AdminProfile extends Controller
{
	/**
	 * Display a listing of the resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function index()
	{
		$user = User::where('id', auth::user()->id)->first();
		$department = Department::all();
		return view('admin.profile', compact('user', 'department'));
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
		//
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
	public function update(Request $request, User $adminprofile)
	{
		if ($request->password == null) {
			$request->validate([
				'first_name' => 'required',
				'last_name' => 'required',
				'address' => 'nullable',
				'state' => 'nullable',
				'zip_code' => 'required',
				'city' => 'required',
				'contact' => 'required',
				'email' =>
					'required|unique:clients,email,' .
					$adminprofile->id .
					',id',
			]);

			$name = $request->first_name . ' ' . $request->last_name;

			$adminprofile->update([
				'name' => $name,
				'address' => $request->address,
				'state' => $request->state,
				'zip_code' => $request->zip_code,
				'city' => $request->city,
				'contact' => $request->contact,
				'email' => $request->email,
				'type' => 2,
			]);
		} else {
			$request->validate([
				'first_name' => 'required',
				'last_name' => 'required',
				'address' => 'nullable',
				'state' => 'nullable',
				'zip_code' => 'required',
				'city' => 'required',
				'contact' => 'required',
				'email' =>
					'required|unique:clients,email,' .
					$adminprofile->id .
					',id',
				'password' => ['required', Rules\Password::defaults()],
			]);
			$name = $request->first_name . ' ' . $request->last_name;

			$adminprofile->update([
				'name' => $name,
				'address' => $request->address,
				'state' => $request->state,
				'zip_code' => $request->zip_code,
				'city' => $request->city,
				'contact' => $request->contact,
				'email' => $request->email,
				'password' => Hash::make($request->password),
				'type' => 2,
			]);
		}
		return redirect()
			->route('adminprofile.index')
			->with('success', 'Team Updated Successfully');
	}

	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function destroy($id)
	{
		//
	}

	public function adminprofileimage(Request $request)
	{
		$request->validate([
			'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:4048',
		]);

		if ($image = $request->file('image')) {
			$destinationPath = 'image/admin';
			$profileImage =
				$request->id . '.' . $image->getClientOriginalExtension();

			$image->move($destinationPath, $profileImage);
		}

		$userimage = User::where('id', $request->id)->update([
			'image' => $profileImage,
		]);

		return redirect()
			->route('adminprofile.index')
			->with('success', 'Team image Successfully');
	}
}
