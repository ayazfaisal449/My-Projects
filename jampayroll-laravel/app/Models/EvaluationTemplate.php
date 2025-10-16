<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EvaluationTemplate extends Model
{
    protected $fillable = [
        'company_id',
        'created_by',
        'title',
        'description',
        'total_score',
        'evaluation_type',
        'comments',
    ];

    public function company(): BelongsTo 
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function createdBy(): BelongsTo 
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function evaluationSections(): HasMany 
    {
        return $this->hasMany(EvaluationSection::class, 'evaluation_template_id');
    }
}
