<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Symfony\Component\Console\Question\Question;

class QuestionSection extends Model
{
	use SoftDeletes;
	use HasFactory;
	protected $fillable = ['question_id', 'department_id', 'section_id'];

	public function question()
	{
		return $this->BelongsTo(QuestionBank::class, 'question_id');
	}

	public function department()
	{
		return $this->BelongsTo(Department::class);
	}

	public function section()
	{
		return $this->BelongsTo(Section::class);
	}
}
