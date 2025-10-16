<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuestionBank;
use App\Models\ReportedQuestions;
use Illuminate\Http\Request;

class ReportedQuestionsController extends Controller
{
	/**
	 * Display a listing of the resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function index()
	{
		// $question_ids = ReportedQuestions::select('question_id')->get();
		// $id = [];
		// foreach ($question_ids as $question_id) {
        //     $id[] = $question_id->question_id;
		// }

		// $question_sections = QuestionBank::whereIn('id', $id)
        // ->wherehas('sections')
        // ->get();

        $question_sections = ReportedQuestions::with('questions.sections')->latest()->get();

		return view('admin.reportedquestions', compact('question_sections'));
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
	 * @param  \App\Models\ReportedQuestions  $reportedQuestions
	 * @return \Illuminate\Http\Response
	 */
	public function show(ReportedQuestions $reportedQuestions)
	{
		//
	}

	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  \App\Models\ReportedQuestions  $reportedQuestions
	 * @return \Illuminate\Http\Response
	 */
	public function edit($id)
	{

	}
	public function questionbankEdit(Request $request)
	{
          try
          {
            $item = ReportedQuestions::find($request->id);
            return view('admin.__reportedquestions', compact('item'))->render();
          }
          catch (\Exception $e)
          {
            return $e->getMessage();
          }

	}

	/**
	 * Update the specified resource in storage.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @param  \App\Models\ReportedQuestions  $reportedQuestions
	 * @return \Illuminate\Http\Response
	 */
	public function update(
		Request $request,
		ReportedQuestions $reportedQuestions
	) {
		//
	}

	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  \App\Models\ReportedQuestions  $reportedQuestions
	 * @return \Illuminate\Http\Response
	 */
	public function destroy($id)
	{
        $question_sections = ReportedQuestions::find($id);
        $question_sections->delete();
        // dd($question_sections);

        // $question_sections = ReportedQuestions::where(
		// 	'question_id',
		// 	$id
		// )->delete();

        return back()->with('success', 'Deleted Successfully');


	}


}
