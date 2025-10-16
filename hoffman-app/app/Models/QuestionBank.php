<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class QuestionBank extends Model
{
	use SoftDeletes;
	use HasFactory;
	protected $fillable = [
		'department_id',
		'section',
		'question',
		'answer',
		'option2',
		'option3',
		'option4',
		'status',
		'reference',
		'created_by',
		'deleted_at',
	];

	public function department()
	{
		return $this->belongsTo(Department::class)->withTrashed();
	}

	public function section()
	{
		return $this->belongsTo(Section::class)->withTrashed();
	}

	public function sections()
	{
		return $this->belongsToMany(Section::class,QuestionSection::class,'question_id')->withTrashed();
	}
	public function distinctSections()
	{
		return $this->belongsToMany(Section::class,QuestionSection::class,'question_id')->withTrashed()->distinct();
	}

	public function testResultDetails()
	{
		return $this->hasMany(
			Test_Result_details::class,
			'question_id'
		)->withTrashed();
	}

    // resported questions
    public function reportedQuestions()
    {
        return $this->hasMany(ReportedQuestions::class,'question_id','id');
    }

}
