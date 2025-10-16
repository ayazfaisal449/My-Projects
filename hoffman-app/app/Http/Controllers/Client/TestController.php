<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\QuestionBank;
use App\Models\QuestionSection;
use App\Models\Test;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TestController extends Controller
{
	/**
	 * Display a listing of the resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function index(Request $request)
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
	/*public function store(Request $request)
	{
		$request->validate([
			'no_question' => 'required',
		]);
		$no_of_questions = $request->no_question;

		//		$questions = QuestionSection::with('question.testResultDetails')
		//			->where('department_id', $request->department_id)
		//			->whereIn('section_id', $request->section_id)
		//			->inRandomOrder()
		//			->limit($request->noquestion)
		//			->distinct()
		//			->get();

		if ($request->has('all_check')) {
			$questions = QuestionBank::whereHas('testResultDetails', function (
				$query
			) {
				$query
					->where('check', 1)
					->where('user_id', auth::user()->id)
					->havingRaw('COUNT(*) <= 1');
			})
				->with('testResultDetails')
				->where('department_id', $request->department_id)
				->where('status', 1)
				->inRandomOrder()
				->limit($no_of_questions)
				->get();
		} else {
			$ids = $request->section_id;
			$questions = QuestionBank::whereHas('sections', function (
				$query
			) use ($ids) {
				$query->whereIn('section_id', $ids);
			})
				->whereHas('testResultDetails', function ($query) {
					$query
						->where('check', 1)
						->where('user_id', auth::user()->id)
						->havingRaw('COUNT(*) <= 1');
				})
				->with('testResultDetails')
				->where('department_id', $request->department_id)
				->where('status', 1)
				->inRandomOrder()
				->limit($no_of_questions)
				->get();
		}

		return view(
			'client.startTest',
			compact('questions', 'no_of_questions')
		);
	}*/

    public function store(Request $request)
	{
	    $request->validate([
            'no_question' => 'required',
        ]);
        $no_of_questions = $request->no_question;
        $userId = auth()->user()->id;

        $query = QuestionBank::with('testResultDetails')
            ->where('department_id', $request->department_id)
            ->where('status', 1)
            ->inRandomOrder()
            ->limit($no_of_questions);


        if ($request->has('all_check')) {
            $query->whereHas('testResultDetails', function ($query) use ($userId) {
                $query->where('check', 1)
                    ->where('user_id', $userId)
                    ->havingRaw('COUNT(*) <= 1');
            });
        } else {
            $sectionIds = $request->section_id;
            $query->whereHas('sections', function ($query) use ($sectionIds) {
                $query->whereIn('section_id', $sectionIds);
            });
        }

        $questions = $query->get();
        
        return view('client.startTest', compact('questions', 'no_of_questions'));
// 		$request->validate([
// 			'no_question' => 'required',
// 		]);
// 		$no_of_questions = $request->no_question;

// 		if ($request->has('all_check')) {
// 			$questions = QuestionBank::whereHas('testResultDetails', function (
// 				$query
// 			) {
// 				$query
// 					->where('check', 1)
// 					->where('user_id', auth::user()->id)
// 					->havingRaw('COUNT(*) <= 1');
// 			})
// 				->with('testResultDetails')
// 				->where('department_id', $request->department_id)
// 				->where('status', 1)
// 				->inRandomOrder()
// 				->limit($no_of_questions)
// 				->get();
// 		} else {
// 				$sectionIds = $request->section_id;
//                 $userId = auth()->user()->id;
                
//                 $questions = QuestionBank::whereHas('sections', function ($query) use ($sectionIds) {
//                     $query->whereIn('section_id', $sectionIds);
//                 })
//                 ->with('testResultDetails')
//                 ->where('department_id', $request->department_id)
//                 ->where('status', 1)
//                 ->inRandomOrder()
//                 ->limit($no_of_questions)
//                 ->get();
// 		}


// 		return view(
// 			'client.startTest',
// 			compact('questions', 'no_of_questions')
// 		);
	}

	/**
	 * Display the specified resource.
	 *
	 * @param  \App\Models\Test  $test
	 * @return \Illuminate\Http\Response
	 */
	public function show(Test $test)
	{
		//
	}

	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  \App\Models\Test  $test
	 * @return \Illuminate\Http\Response
	 */
	public function edit(Test $test)
	{
		//
	}

	/**
	 * Update the specified resource in storage.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @param  \App\Models\Test  $test
	 * @return \Illuminate\Http\Response
	 */
	public function update(Request $request, Test $test)
	{
		//
	}

	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  \App\Models\Test  $test
	 * @return \Illuminate\Http\Response
	 */
	public function destroy(Test $test)
	{
		//
	}
}
