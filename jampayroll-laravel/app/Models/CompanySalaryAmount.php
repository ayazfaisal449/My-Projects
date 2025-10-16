<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompanySalaryAmount extends Model
{
    protected $fillable = [
        'company_salary_id',
        'gross_income',
        'pay_type',
        'deduction_name',
        'tax_name',
        'deduction_amount',
        'tax_amount',
        'net_income',
        'status',
    ];

    public function companySalary(): BelongsTo 
    {
        return $this->belongsTo(CompanySalary::class, 'company_salary_id');
    }
}
