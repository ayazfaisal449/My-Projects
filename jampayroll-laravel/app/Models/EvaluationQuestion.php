<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EvaluationQuestion extends Model
{
    protected $fillable = [
        'evaluation_section_id',
        'scale_id',
        'question_text',
        'slug',
        'answer_type',
        'order',
    ];

    public function evaluationSection(): BelongsTo 
    {
        return $this->belongsTo(EvaluationSection::class, 'evaluation_section_id');
    }

    public function scale(): BelongsTo
    {
        return $this->belongsTo(Scale::class, 'scale_id');
    }
}
