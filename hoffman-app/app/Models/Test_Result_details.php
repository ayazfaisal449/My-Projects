<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Test_Result_details extends Model
{
	use HasFactory;
	use SoftDeletes;

	protected $fillable = [
		'question_id',
		'answer_given',
		'answer',
		'check',
		'status',
		'test_result_id',
		'user_id',
	];
	public function question()
	{
		return $this->belongsTo(QuestionBank::class)->withTrashed();
	}
}
