<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
	use HasFactory;

	protected $fillable = [
		'first_name',
		'last_name',
		'department_id',
		'address',
		'state',
		'country',
		'city',
		'contact',
		'email',
		'password',
		'type',
		'image',
		'rank_id',
	];

	public function department()
	{
		return $this->BelongsTo(Department::class);
	}
}
