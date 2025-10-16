<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Department;
use App\Models\Ranks;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class ClientController extends Controller
{
	/**
	 * Display a listing of the resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function index()
	{
		$ranks = Ranks::all();
		$department = Department::all();
		$clients = User::whereIn('role', [3, 4])
			->with('department')
			->wherehas('department')
			->get();

		return view('admin.client', compact('department', 'clients', 'ranks'));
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
			'first_name' => 'required',
			'last_name' => 'required',
			'department_id' => 'required',
			'rank_id' => 'required',
			'address' => 'nullable',
			'state' => 'nullable',
			'country' => 'nullable',
			'city' => 'nullable',
			'contact' => 'required',
			'email' => [
				'required',
				'string',
				'email',
				'max:255',
				'unique:clients',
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
		//
		//			$image->move($destinationPath, $profileImage);
		//		}

		$client = User::create([
			'name' => $name,
			'department_id' => $request->department_id,
			'rank_id' => $request->rank_id,
			'address' => $request->address,
			'state' => $request->state,
			'country' => $request->country,
			'city' => $request->city,
			'contact' => $request->contact,
			'email' => $request->email,
			'password' => Hash::make($request->password),
			'type' => 2,
			'status' => 1,
			'role' => 3,
		]);

		return redirect()
			->route('client.index')
			->with('success', 'Client Added Successfully');
	}

	/**
	 * Display the specified resource.
	 *
	 * @param  \App\Models\Client  $client
	 * @return \Illuminate\Http\Response
	 */
	public function show(Client $client)
	{
		//
	}

	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  \App\Models\Client  $client
	 * @return \Illuminate\Http\Response
	 */
	public function edit(Client $client)
	{
		//
	}

	/**
	 * Update the specified resource in storage.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @param  \App\Models\Client  $client
	 * @return \Illuminate\Http\Response
	 */
	public function update(Request $request, User $client)
	{
		if ($request->password == null) {
			$request->validate([
				'first_name' => 'required',
				'last_name' => 'required',
				'department_id' => 'required',
				'address' => 'nullable',
				'state' => 'nullable',
				'country' => 'required',
				'city' => 'required',
				'contact' => 'required',
				'email' =>
					'required|unique:clients,email,' . $client->id . ',id',
			]);

			$client->update([
				'first_name' => $request->first_name,
				'last_name' => $request->last_name,
				'department_id' => $request->department_id,
				'address' => $request->address,
				'state' => $request->state,
				'country' => $request->country,
				'city' => $request->city,
				'contact' => $request->contact,
				'email' => $request->email,
				'type' => 2,
			]);
		} else {
			$request->validate([
				'first_name' => 'required',
				'last_name' => 'required',
				'department_id' => 'required',
				'address' => 'nullable',
				'state' => 'nullable',
				'country' => 'required',
				'city' => 'required',
				'contact' => 'required',
				'email' =>
					'required|unique:clients,email,' . $client->id . ',id',
				'password' => ['required', Rules\Password::defaults()],
			]);

			$client->update([
				'first_name' => $request->first_name,
				'last_name' => $request->last_name,
				'department_id' => $request->department_id,
				'address' => $request->address,
				'state' => $request->state,
				'country' => $request->country,
				'city' => $request->city,
				'contact' => $request->contact,
				'email' => $request->email,
				'password' => Hash::make($request->password),
				'type' => 2,
			]);
		}

		return redirect()
			->route('client.index')
			->with('success', 'Client Updated Successfully');
	}

	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  \App\Models\Client  $client
	 * @return \Illuminate\Http\Response
	 */
	public function destroy(User $client)
	{
		$client->delete();
		return redirect()
			->route('client.index')
			->with('fail', 'Deleted Successfully');
	}

	public function statusChange(Request $request)
	{
		$client = User::find($request->user_id);
		$client->status = $request->status;
		$client->save();

		return response()->json([
			'success' => 'Client status change successfully.',
		]);
	}
}
