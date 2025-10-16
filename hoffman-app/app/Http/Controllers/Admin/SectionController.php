<?php

namespace App\Http\Controllers\Admin;

use App\Models\QuestionBank;
use App\Models\QuestionSection;
use App\Models\Section;
use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Stripe\ApiOperations\Delete;

class SectionController extends Controller
{
	/**
	 * Display a listing of the resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function index()
	{
		$department = Department::get();
		$section = Section::orderBy('section_name', 'ASC')->get();
		return view('admin.section', compact('section', 'department'));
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
		$section_name = str::upper($request->section_name);
		$request->validate([
			'section_name' => 'required',
			'department_id' => 'required',
		]);
		$section = Section::create([
			'section_name' => $section_name,
			'department_id' => $request->department_id,
		]);

		return redirect()
			->route('section.index')
			->with('success', 'Section Added Succeessfully');
	}

	/**
	 * Display the specified resource.
	 *
	 * @param  \App\Models\Section  $section
	 * @return \Illuminate\Http\Response
	 */
	public function show(Section $section)
	{
		//
	}

	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  \App\Models\Section  $section
	 * @return \Illuminate\Http\Response
	 */
	public function edit(Section $section)
	{
		//
	}

	/**
	 * Update the specified resource in storage.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @param  \App\Models\Section  $section
	 * @return \Illuminate\Http\Response
	 */
	public function update(Request $request, Section $section)
	{
		$section_name = str::upper($request->section_name);
		$request->validate([
			'section_name' => 'required',
			'department_id' => 'required',
		]);
		$section->update([
			'section_name' => $section_name,
			'department_id' => $request->department_id,
		]);

		return redirect()
			->route('section.index')
			->with('success', 'Section Updated Succeessfully');
	}

	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  \App\Models\Section  $section
	 * @return \Illuminate\Http\Response
	 */
	public function destroy(Section $section)
	{
		$question_ids = QuestionSection::where(
			'section_id',
			$section->id
		)->get();

		foreach ($question_ids as $question_id) {
			$question_id->delete();
		}

		$section->delete();
		return redirect()
			->route('section.index')
			->with('fail', 'Deleted Successfully');
	}
}
