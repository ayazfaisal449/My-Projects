<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuestionBank;
use App\Models\QuestionSection;
use Auth;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use APP\Imports\QuestionsImport;
use Rap2hpoutre\FastExcel\FastExcel;

class QuestionsImportController extends Controller
{
	public function import(Request $request)
	{
	    set_time_limit(800);
	    ini_set('memory_limit', '812M');

		$filename = $request->file->getClientOriginalName();
		$request->file->storeAs('public/csv', $filename);
		$path = public_path('storage/csv/' . $filename);
		// prettier-ignore
		$collection = (new FastExcel)->import($path);
		foreach ($collection as $item) {

			if (
				!empty($item['Questions']) &&
				!empty($item['Option1(Answer)']) &&
				!empty($item['Option2']) &&
				!empty($item['Option3']) &&
				!empty($item['Option4'])
			) {

				$user = QuestionBank::create([
					'question' => $item['Questions'],
					'answer' => $item['Option1(Answer)'],
					'option2' => $item['Option2'],
					'option3' => $item['Option3'],
					'option4' => $item['Option4'],
					'reference' => $item['Reference'],
					'department_id' => $request->department_id,
					'created_by' => auth()->user()->id,
					'status' => '1',
				]);
                // dd($user);
				$question_id = $user->id;

				// foreach ($question_id as $id) {
					for ($i = 0; $i < count($request->section_id); $i++) {

						$questionsection = QuestionSection::create([
							'section_id' => $request->section_id[$i],
                            'question_id' => $question_id,
                            'department_id' => $request->department_id,
                        ]);
                    }
                // }
            }
        }

        return redirect()
            ->route('questionbank.index')
            ->with('success', 'Question Added Successfully');
    }
}
