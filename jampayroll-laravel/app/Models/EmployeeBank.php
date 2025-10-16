<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeBank extends Model
{
    protected $fillable = [
        'employee_id',
        'account_holder_name',
        'account_number',
        'bank_name',
        'branch',
        'bank_code',
        'account_type',
        'cheque',
    ];

    public function employee(): BelongsTo 
    {
        return $this->belongsTo(Employee::class);
    }
}
