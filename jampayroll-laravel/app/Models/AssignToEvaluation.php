<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssignToEvaluation extends Model
{
    protected $fillable = [
        'assign_for_evaluation_id',
        'user_id',
    ];

    /**
     * The user that this evaluation is assigned to.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The evaluation that this assignment belongs to.
     */
    public function assignForEvaluation()
    {
        return $this->belongsTo(AssignForEvaluation::class);
    }
}
