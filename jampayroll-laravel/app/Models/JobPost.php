<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobPost extends Model
{
    protected $fillable = [
        'company_id',
        'created_by',
        'job_title',
        'slug',
        'employment_type',
        'department',
        'role',
        'expected_closing_date',
        'location_id',
        'job_description',
        'status',
    ];

    public function user(): BelongsTo 
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function company(): BelongsTo 
    {
        return $this->belongsTo(User::class, 'company_id');
    }

    public function applicants(): HasMany 
    {
        return $this->hasMany(ApplicantTracking::class, 'job_post_id');
    }

    public function location(): BelongsTo 
    {
        return $this->belongsTo(Location::class, 'location_id');
    }
}
