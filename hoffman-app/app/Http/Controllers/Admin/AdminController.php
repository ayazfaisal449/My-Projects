<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\QuestionBank;
use App\Models\TestResult;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
	//
	public function index()
	{
		$department = Department::wherehas('section')
			->with('questionBank')
			->get();

		$filter = TestResult::whereRaw(
			'created_at >= (CURDATE()-INTERVAL 1 MONTH)'
		)->get();

		$results = TestResult::get();
        //$results = TestResult::with('test_details.question', 'users')->get();
		$user = User::whereIn('role', [1, 2])->get();
		$client = User::whereIn('role', [3, 4])->get();
		$questionbank = QuestionBank::all();
		return view(
			'admin.index',
			compact(
				'user',
				'questionbank',
				'client',
				'department',
				'filter',
				'results'
			)
		);
	}
}
