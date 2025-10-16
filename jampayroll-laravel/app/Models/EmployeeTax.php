<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeeTax extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'tax_name',
        'tax_amount', 
        'tax_threshold', 
        'tax_type'
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
