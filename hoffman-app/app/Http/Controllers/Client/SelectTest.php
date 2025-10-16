<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Section;
use Auth;
use Illuminate\Http\Request;

class SelectTest extends Controller
{
	public function index()
	{
		$dep_id = auth::user()->department_id;
		$sections = Section::where('department_id', $dep_id)
			->orderby('section_name', 'asc')
			->get();
		$departments = Department::whereId($dep_id)->get();
		return view('client.select_test', compact('departments', 'sections'));
	}

	public function getAjax(Request $request)
	{
		$resp = [];
		$resp['error'] = true;

		$section = Section::where('department_id', $request->id)
			->orderby('section_name', 'asc')
			->pluck('section_name', 'id');

		if ($section) {
			$resp['error'] = false;
			$resp['options'] = view(
				'client.question_section',
				compact('section')
			)->render();
		}
		return response()->json($resp, 200);
	}
}
