<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EvaluationSection extends Model
{
    protected $fillable = [
        'evaluation_template_id',
        'name',
        'order',
    ];

    public function evaluationTemplate(): BelongsTo 
    {
        return $this->belongsTo(EvaluationTemplate::class, 'evaluation_template_id');
    }

    public function evaluationQuestions(): HasMany 
    {
        return $this->hasMany(EvaluationQuestion::class, 'evaluation_section_id');
    }
}
