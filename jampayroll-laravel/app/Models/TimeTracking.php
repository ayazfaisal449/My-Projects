<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TimeTracking extends Model
{
    protected $fillable = [
        'user_id',
        'employee_id',
        'clock_in',
        'clock_out',
        'note',
        'status',
    ];

    public function user(): BelongsTo 
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function employee(): BelongsTo 
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }

    public function leaveType(): BelongsTo 
    {
        return $this->belongsTo(LeaveType::class, 'leave_type_id', 'id');
    }
}
