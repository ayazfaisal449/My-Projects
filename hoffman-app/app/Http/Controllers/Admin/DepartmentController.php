<?php

namespace App\Http\Controllers\Admin;

use App\Models\Department;
use App\Http\Controllers\Controller;
use App\Models\Price;
use App\Models\QuestionBank;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DepartmentController extends Controller
{
	/**
	 * Display a listing of the resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function index()
	{
		$department = Department::with('price')->get();
		$prices = Price::all();
		return view('admin.department', compact('department', 'prices'));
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
		$dep_name = str::upper($request->dep_name);
		$request->validate([
			'dep_name' => 'required|unique:departments,dep_name',
			'test_date' => 'required',
			'price_id' => 'required',
		]);
		$key =
			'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';
		//dd($key);
		$stripe = new \Stripe\StripeClient($key);
		$stripe->prices->create([
			'unit_amount' => $request->price_id * 100,
			'currency' => 'usd',
			'recurring' => ['interval' => 'month'],
			'product' => 'prod_L74WZ2XvyQUDDJ',
		]);
		$price = $stripe->prices->all(['limit' => 1]);

		$pricename = $price->data[0]->id;
		$price_stripe_key = $price->data[0]->unit_amount / 100;
		$prices = Price::create([
			'price_name' => $price_stripe_key,
			'stripe_key' => $pricename,
		]);
		$price_id = Price::where('stripe_key', $pricename)->value('id');

		$department = Department::create([
			'dep_name' => $dep_name,
			'test_date' => $request->test_date,
			'price_id' => $price_id,
		]);

		return redirect()
			->route('department.index')
			->with('success', 'Department Added Successfully');
	}

	/**
	 * Display the specified resource.
	 *
	 * @param  \App\Models\Department  $department
	 * @return \Illuminate\Http\Response
	 */
	public function show(Department $department)
	{
		//
	}

	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  \App\Models\Department  $department
	 * @return \Illuminate\Http\Response
	 */
	public function edit(Department $department)
	{
		//
	}

	/**
	 * Update the specified resource in storage.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @param  \App\Models\Department  $department
	 * @return \Illuminate\Http\Response
	 */
	public function update(Request $request, Department $department)
	{
		$dep_name = str::upper($request->dep_name);
		$request->validate([
			'dep_name' => 'required',
			'test_date' => 'required',
			'price_id' => 'required',
		]);
		$key =
			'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';
		$stripe = new \Stripe\StripeClient($key);
		$stripe->prices->create([
			'unit_amount' => $request->price_id * 100,
			'currency' => 'usd',
			'recurring' => ['interval' => 'month'],
			'product' => 'prod_L74WZ2XvyQUDDJ',
		]);

		$price = $stripe->prices->all(['limit' => 1]);
		$pricename = $price->data[0]->id;
		$price_stripe_key = $price->data[0]->unit_amount / 100;
		$prices = Price::where('id', $request->id)->update([
			'price_name' => $price_stripe_key,
			'stripe_key' => $pricename,
		]);
		$price_id = Price::where('stripe_key', $pricename)->value('id');
		$department->update([
			'dep_name' => $dep_name,
			'test_date' => $request->test_date,
			'price_id' => $price_id,
		]);

		return redirect()
			->route('department.index')
			->with('success', 'Department updated Successfully');
	}

	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  \App\Models\Department  $department
	 * @return \Illuminate\Http\Response
	 */
	public function destroy(Department $department)
	{
		$sections = Section::where('department_id', $department->id)->get();
		foreach ($sections as $section) {
			$section->delete();
		}

		$questions = QuestionBank::where(
			'department_id',
			$department->id
		)->get();
		foreach ($questions as $question) {
			$question->delete();
		}
		$department->delete();
		return redirect()
			->route('department.index')
			->with('fail', 'Deleted Successfully');
	}
}
