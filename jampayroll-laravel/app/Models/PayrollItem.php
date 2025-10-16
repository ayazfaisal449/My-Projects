<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PayrollItem extends Model
{
    protected $fillable = [
        'payroll_id',
        'employee_id',
        'base_salary',
        'total_hours',
        'overtime_hours',
        'gross_salary',
        'deductions',
        'net_salary',
        'tax',
    ];

    public function payroll(): BelongsTo
    {
        return $this->belongsTo(Payroll::class, 'payroll_id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function adjustments(): HasMany
    {
        return $this->hasMany(PayrollItemAdjustment::class);
    }

    public function taxesApplied()
    {
        return $this->adjustments()->where('type', 'tax');
    }

    public function deductionsApplied()
    {
        return $this->adjustments()
            ->where(function ($query) {
                $query->where('type', 'pre_tax_deduction')
                    ->orWhere('type', 'post_tax_deduction');
            });
    }
}
