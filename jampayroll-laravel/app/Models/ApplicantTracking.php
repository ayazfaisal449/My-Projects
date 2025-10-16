<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicantTracking extends Model
{
    protected $fillable = [
        'user_id',
        'job_post_id',
        'name',
        'experience',
        'job_title',
        'photo',
        'resume',
        'resume_name',
        'status',
        'schedule_interview',
        'email'
    ];

    public function scopeStatus(Builder $query, $status): void
    {
        $query->where('status', $status)->latest('created_at');
    }

    public function jobPost(): BelongsTo 
    {
        return $this->belongsTo(JobPost::class, 'job_post_id');
    }

    public function user(): BelongsTo 
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
