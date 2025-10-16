<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvaluationResponse extends Model
{
    protected $fillable = [
        'assign_self_evaluation_id',
        'assign_for_evaluation_id',
        'assign_evaluation_id',
        'user_id',
        'response',
        'score',
    ];

    protected $casts = [
        'response' => 'array',
    ];
}
