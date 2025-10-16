<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\TestResult;
use App\Models\User;
use Auth;
use Carbon\Carbon;
use DateTime;

class MainController extends Controller
{
	public function index()
	{
        // payment check
        if (Auth::user()->role == 3 && Auth::user()->type == 1) {
            //check for subscription
            $user = User::whereId(Auth::user()->id)->first();
            $dep_id = $user->payment_department_id;

            $department = Department::whereId($dep_id)->first();
            $expiry_date = $department->test_date;
            $expiry_date    = new DateTime($expiry_date);
            if ($expiry_date < Carbon::today()) {
                $user->payment_status = 0;
                $user->save();
            }
        }
		$invoices = [];
		if (Auth::user()->role == 3 && Auth::user()->type == 1) {
			$customer_id = Auth::user()->stripe_id;
			$key = getenv('STRIPE_SECRET');
			$stripe = new \Stripe\StripeClient($key);
			$invoices = $stripe->invoices->all(['customer' => $customer_id]);
			$invoices = $invoices->data;
		}

		$tests = TestResult::where('user_id', auth::user()->id)->get();
		return view('client.index', compact('tests', 'invoices'));
	}
}
