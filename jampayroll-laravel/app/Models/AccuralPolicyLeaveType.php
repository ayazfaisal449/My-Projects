<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccuralPolicyLeaveType extends Model
{
    protected $fillable = [
        'accural_policy_id',
        'leave_type_id',
        'is_enabled',
        'auto_approve_requests',
        'auto_accrual_enabled',
        'annual_accrual_amount',
        'annual_accrual_unit',
        'accrual_start_condition',
        'accrual_condition_val',
        'carry_negative_as_borrowed',
        'is_rollover_allowed',
        'rollover_amount',
        'rollover_unit',
        'rollover_expiry_enabled',
        'rollover_expiry',
        'rollover_expiry_date',
        'has_accrual_cap',
        'accrual_cap_amount',
        'accrual_cap_unit',
    ];

    public function leaveType(): BelongsTo 
    {
        return $this->belongsTo(LeaveType::class, 'leave_type_id');
    }

    public function accuralPolicy(): BelongsTo 
    {
        return $this->belongsTo(AccuralPolicies::class, 'accural_policy_id');
    }
}
