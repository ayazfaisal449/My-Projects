<?php

namespace App\Imports;

use App\Models\QuestionBank;
use Maatwebsite\Excel\Concerns\ToModel;

class QuestionsImport implements ToModel
{
	/**
	 * @param array $row
	 *
	 * @return \Illuminate\Database\Eloquent\Model|null
	 */
	public function model(array $row)
	{
		return new QuestionBank([
			'question' => $row['0'],
			'answer' => $row[1],
			'option2' => $row[2],
			'option3' => $row[3],
			'option4' => $row[4],
			'reference' => $row[5],
		]);
	}
}
