<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveType extends Model
{
    protected $fillable = [
        'company_id',
        'created_by',
        'title',
        'leave_type',
        'status',
    ];

    public function company(): BelongsTo 
    {
        return $this->belongsTo(Company::class);
    }
}
