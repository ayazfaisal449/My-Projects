<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Section;
use Carbon\Carbon;
use Illuminate\Http\Request;

class Payment extends Controller
{
	/**
	 * Display a listing of the resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function index()
	{
		$intent = auth()
			->user()
			->createSetupIntent();

		$departments = Department::whereDate(
			'test_date',
			'>=',
			Carbon::today()
		)->get();
		return view('client.payment', compact('departments', 'intent'));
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
	public function update(Request $request, $id)
	{
		//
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

	public function getajax(Request $request)
	{
		$resp = [];
		$resp['error'] = true;

		$department = Department::whereId($request->id)->first();

		if ($department) {
			$resp['error'] = false;
			$resp['option1'] = $department->test_date;
			$resp['option2'] = $department->price->price_name;
			$resp['option3'] = $department->price->stripe_key;
		}
		return response()->json($resp, 200);
	}

	public function purchase(Request $request)
	{
		$input = $request->all();
		$user = $request->user();
		$paymentMethod = $request->input('payment_method');
		try {
			$user->createOrGetStripeCustomer();
			$user->updateDefaultPaymentMethod($paymentMethod);
			//			$user->charge($request->price_id * 100, $paymentMethod);
			$user->invoiceFor(
				'One-time Subscription',
				$request->price_id * 100
			);
			$user->payment_status = 1;
            $user->department_id = $input['department_id'];
			$user->payment_department_id = $input['department_id'];
			$user->save();
		} catch (\Exception $exception) {
			return back()->with('error', $exception->getMessage());
		}

		return redirect()->route('clientMain.index');
	}
}
