<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Department extends Model
{
	use SoftDeletes;
	use HasFactory;
	protected $fillable = ['dep_name', 'test_date', 'price_id'];

	public function questionbank()
	{
		return $this->hasMany(QuestionBank::class);
	}

	public function questionsection()
	{
		return $this->hasMany(QuestionSection::class);
	}

	public function section()
	{
		return $this->hasMany(Section::class);
	}

	public function price()
	{
		return $this->belongsTo(Price::class, 'price_id', 'id');
	}

	public function user()
	{
		return $this->hasMany(User::class);
	}
}
