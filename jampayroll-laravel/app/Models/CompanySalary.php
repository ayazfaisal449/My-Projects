<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompanySalary extends Model
{
    protected $fillable = [
        'company_id',
        'created_by',
        'salary_period',
        'salary_from',
        'salary_to',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function salaryAmounts(): HasMany 
    {
        return $this->hasMany(CompanySalaryAmount::class, 'company_salary_id');
    }
}
