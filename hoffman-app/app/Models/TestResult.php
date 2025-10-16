<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TestResult extends Model
{
	use HasFactory;
	use SoftDeletes;

	protected $fillable = [
		'no_of_question',
		'no_of_right',
		'no_of_wrongs',
		'accuracy',
		'accuracy',
		'status',
		'user_id',
	];

	public function test_details()
	{
		return $this->hasMany(Test_Result_details::class)->withTrashed();
	}

	public function users()
	{
		return $this->belongsTo(User::class, 'user_id');
	}
}
