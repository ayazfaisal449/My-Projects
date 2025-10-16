<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class AssignEvaluation extends Model
{
    protected $fillable = [
        'company_id',
        'created_by',
        'evaluation_template_id',
        'evaluation_type',
        'schedule',
        'repeat_every',
        'time_unit',
    ];

    public function evaluationTemplate(): BelongsTo
    {
        return $this->belongsTo(EvaluationTemplate::class, 'evaluation_template_id');
    }

    public function selfEvaluationAssignments(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'assign_self_evaluations')
            ->withPivot(['due_date', 'status','id'])->withTimestamps();
    }

    public function forEvaluationAssignments(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'assign_for_evaluations')
            ->withPivot(['due_date','id','status'])
            ->withTimestamps();
    }

    public function performedBy(): HasManyThrough
    {
        return $this->hasManyThrough(AssignToEvaluation::class, AssignForEvaluation::class);
    }

    public function selfEvaluationResponses(): HasMany 
    {
        return $this->hasMany(EvaluationResponse::class, 'assign_evaluation_id');
    }
}
