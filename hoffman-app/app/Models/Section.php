<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Section extends Model
{
	use SoftDeletes;
	use HasFactory;
	protected $fillable = ['section_name', 'department_id'];

	public function department()
	{
		return $this->BelongsTo(Department::class);
	}

	public function questionSections()
	{
		return $this->hasMany(QuestionSection::class);
	}

	public function questions()
	{
		return $this->belongsToMany(
			QuestionBank::class,
			QuestionSection::class
		);
	}
}
