<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeLeaveBalance extends Model
{
    protected $fillable = [
        'employee_id', 
        'leave_type_id', 
        'year', 
        'yearly_total',
        'last_accrual_date',
        'accrued', 
        'used', 
        'reserved', 
        'rollover', 
        'lost',
        'adjusted', 
        'borrowed_last_year', 
        'pending_approval',
        'has_accrued_after_probation',
    ];

    protected $appends = ['available_now'];

        public function leaveType(): BelongsTo
    {
        return $this->belongsTo(LeaveType::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function getAvailableNowAttribute(): float
    {
        $available = (
            $this->yearly_total
            + $this->accrued
            + $this->rollover
            + $this->borrowed_last_year
        ) - (
            $this->used
            + $this->reserved
            + $this->pending_approval
            + $this->lost
        );

        return max(0, $available);
    }

}
