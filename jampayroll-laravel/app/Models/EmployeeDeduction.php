<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeeDeduction extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id', 
        'deducation_name',
        'amount',
        'amount_currency',
        'threshold',
        'threshold_currency',
        'frequency',
        'start_date',
        'end_date',
        'deduction_type',
        'status',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
