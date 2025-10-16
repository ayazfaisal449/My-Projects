<?php

namespace App\Http\Controllers\Admin;

use App\Models\QuestionBank;
use App\Models\QuestionSection;
use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Exception;

class QuestionBankController extends Controller
{
	/**
	 * Display a listing of the resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function index()
	{

		// $department = Department::wherehas('section')
		// 	// ->withCount('questionBank', 'questionsection')
		// 	->with('questionBank', 'questionsection')
		// 	->get();


		$department = Department::withCount([
			'questionsection as unique_section_count' => function ($query) {
				$query->select(DB::raw('COUNT(DISTINCT section_id)'));
			},'questionBank'
		])->whereHas('questionsection')
		  ->get();

        $departments = Department::all();

		return view('admin.questionBank', compact('department', 'departments'));
	}

	/**
	 * Show the form for creating a new resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function create()
	{
		$department = Department::all();
		return view('admin.addquestion', compact('department'));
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
			'department_id' => 'required',
			'section_id.*' => 'required',
			'question' => 'required',
			'answer' => 'required',
			'option2' => 'required',
			'option3' => 'required',
			'option4' => 'required',
			'reference' => 'nullable',
		]);

		try {
			DB::beginTransaction();
			$questionbank = QuestionBank::create([
				'department_id' => $request->department_id,
				'question' => $request->question,
				'answer' => $request->answer,
				'option2' => $request->option2,
				'option3' => $request->option3,
				'option4' => $request->option4,
				'reference' => $request->reference,
				'created_by' => auth()->user()->name,
			]);
			for ($i = 0; $i < count($request->section_id); $i++) {
				$questionsection = QuestionSection::create([
					'section_id' => $request->section_id[$i],
					'question_id' => $questionbank->id,
					'department_id' => $request->department_id,
				]);
			}

			DB::commit();
		} catch (\Exception $e) {
			DB::rollBack();
			return Redirect::back()->withErrors('Sorry something went wrong');
		}
		return redirect()
			->route('questionbank.index')
			->with('success', 'Question Added Successfully');
	}

	/**
	 * Display the specified resource.
	 *
	 * @param  \App\Models\QuestionBank  $questionBank
	 * @return \Illuminate\Http\Response
	 */
	public function show(QuestionBank $questionBank)
	{
		//
	}

	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  \App\Models\QuestionBank  $questionBank
	 * @return \Illuminate\Http\Response
	 */
	public function edit(QuestionBank $questionBank)
	{
		//        return view('admin.edit_question_detail',compact('questionBank'));
	}

	/**
	 * Update the specified resource in storage.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @param  \App\Models\QuestionBank  $questionBank
	 * @return \Illuminate\Http\Response
	 */
	public function update(Request $request, QuestionBank $questionbank)
	{
		$request->validate([
			'question' => 'required',
			'answer' => 'required',
			'option2' => 'required',
			'option3' => 'required',
			'option4' => 'required',
			'reference' => 'nullable',
		]);

		$questionbank->update([
			'question' => $request->question,
			'answer' => $request->answer,
			'option2' => $request->option2,
			'option3' => $request->option3,
			'option4' => $request->option4,
			'reference' => $request->reference,
			'created_by' => auth()->user()->name,
		]);

		return redirect()
			->route('questionbank.index')
			->with('success', 'Question Updated Successfully');
	}

	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  \App\Models\QuestionBank  $questionBank
	 * @return \Illuminate\Http\Response
	 */
    public function delete($id){

        $question_sections = QuestionSection::where(
			'question_id',
			$id
		)->get();
		foreach ($question_sections as $question_section) {
			$question_section->delete();
		}
        QuestionBank::where('id',$id)->delete();
        return redirect()
			->route('reportedquestions.index')
			->with('fail', 'Deleted Successfully');


    }
	public function destroy(QuestionBank $questionbank)
	{

        // dd($questionbank);
		// $question_sections = QuestionSection::where(
		// 	'question_id',
		// 	$questionbank->id
		// )->get();
		// foreach ($question_sections as $question_section) {
		// 	$question_section->delete();
		// }

        // $question_sections = ReportedQuestions::find($id);
        // $question_sections->delete();
		// $questionbank->delete();



		return redirect()
			->route('questionbank.index')
			->with('fail', 'Deleted Successfully');
	}

	public function getajax(Request $request)
	{
		$resp = [];
		$resp['error'] = true;

		$section = Section::where('department_id', $request->id)->pluck(
			'section_name',
			'id'
		);

		if ($section) {
			$resp['error'] = false;
			$resp['options'] = view(
				'admin.add_question_sections',
				compact('section')
			)->render();
		}
		return response()->json($resp, 200);
	}

	public function statusChange(Request $request)
	{
		$question_section = QuestionBank::find($request->questionbank_id);
		$question_section->status = $request->status;
		$question_section->save();

		return response()->json([
			'success' => 'Question status change successfully.',
		]);
	}
}
