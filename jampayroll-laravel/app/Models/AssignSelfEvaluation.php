<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class AssignSelfEvaluation extends Model
{
    protected $fillable = [
        'id',
        'assign_evaluation_id',
        'user_id',
        'due_date',
        'status',
    ];
}
