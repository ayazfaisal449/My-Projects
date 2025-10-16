<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class AssignForEvaluation extends Model
{
    protected $fillable = [
        'assign_evaluation_id',
        'user_id',
        'due_date',
        'status',
    ];
    
    /**
     * The user that this evaluation is assigned to.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The evaluation that this assignment belongs to.
     */
    public function assignEvaluation(): BelongsTo
    {
        return $this->belongsTo(AssignEvaluation::class);
    }

    public function assignToEvaluations(): BelongsToMany
    {
        return $this->belongsToMany(AssignToEvaluation::class, 'assign_to_evaluations', 'assign_for_evaluation_id', 'user_id')
            ->withPivot(['due_date', 'status'])
            ->withTimestamps();
    }
}
