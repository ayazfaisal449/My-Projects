<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\QuestionBank;
use App\Models\QuestionSection;
use App\Models\ReportedQuestions;
use App\Models\Test_Result_details;
use App\Models\TestResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use function dd;

class TestResultController extends Controller
{
	/**
	 * Display a listing of the resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function index()
	{
		//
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
		//reported question

		$question_ids = $request->report;
		if ($question_ids != null) {
			foreach ($question_ids as $key => $value) {
				$reported = new ReportedQuestions();
				$reported->question_id = $key;
				$reported->user_id = auth()->user()->id;
				$reported->save();
			}
		}

		// checking answers to get results
		foreach ($request->answer as $key => $value) {
			$questions = QuestionBank::select('id', 'answer')
				->where('id', $key)
				->first();
			$orignal_answer[$questions->id] = $questions->answer;

			//result generated here
			// $result[$key] =
			// 	$request->answer[$key] == $orignal_answer[$key] ? '1' : '0';
			$result[$key] = strcasecmp(trim($request->answer[$key]), trim($orignal_answer[$key])) === 0 ? '1' : '0';
		}
		//end check

		//check for no of rights and wrongs
		$cnt_wrong = count(
			array_filter($result, function ($element) {
				return $element == '0';
			})
		);
		$cnt_right = count(
			array_filter($result, function ($element) {
				return $element == '1';
			})
		);

		$total = count($request->answer);
		//accuracy calculate
		$accuracy = ($cnt_right / $total) * 100;

		//end check for no of rights and wrongs

		try {
			DB::beginTransaction();
			$testResult = TestResult::create([
				'no_of_question' => $request->no_of_question,
				'user_id' => $request->client_id,
				'no_of_right' => $cnt_right,
				'no_of_wrongs' => $cnt_wrong,
				'accuracy' => $accuracy,
			]);

			foreach ($request->answer as $key => $value) {
				$testdetails = Test_Result_details::create([
					'question_id' => $key,
					'answer_given' => $value,
					'answer' => $result[$key],
					'check' => $request->check[$key],
					'test_result_id' => $testResult->id,
					'user_id' => $request->client_id,
				]);
			}

			DB::commit();
			$resultId = $testResult->id;
			return redirect()->route('results.index', compact('resultId'));
		} catch (\Exception $e) {
			return redirect()->route('results.index');
		}
	}

	/**
	 * Display the specified resource.
	 *
	 * @param  \App\Models\TestResult  $testResult
	 * @return \Illuminate\Http\Response
	 */
	public function show(TestResult $testResult)
	{
		//
	}

	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  \App\Models\TestResult  $testResult
	 * @return \Illuminate\Http\Response
	 */
	public function edit(TestResult $testResult)
	{
		//
	}

	/**
	 * Update the specified resource in storage.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @param  \App\Models\TestResult  $testResult
	 * @return \Illuminate\Http\Response
	 */
	public function update(Request $request, TestResult $testResult)
	{
		//
	}

	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  \App\Models\TestResult  $testResult
	 * @return \Illuminate\Http\Response
	 */
	public function destroy(TestResult $testResult)
	{
		//
	}
}
