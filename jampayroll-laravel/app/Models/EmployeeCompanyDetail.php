<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeeCompanyDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',  
        'department_id',
        'shift_id',
        'emp_id',
        'location_id',
        'hire_date', 
        'job_carrer_id', 
        'report_to',
        'status',
        'per_day',
        'per_week',
        'is_contractor',  
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function department(): BelongsTo 
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class, 'shift_id');
    }

    public function location(): BelongsTo 
    {
        return $this->belongsTo(Location::class, 'location_id');
    }

    public function job(): BelongsTo 
    {
        return $this->belongsTo(JobCarrer::class, 'job_carrer_id');
    }
}
