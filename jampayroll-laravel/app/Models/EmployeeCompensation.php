<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeCompensation extends Model
{
    protected $fillable = [
        'employee_id',
        'pay_type_id',
        'pay_rate',
        'amount',
    ];

    public function employee(): BelongsTo 
    {
        return $this->belongsTo(Employee::class);
    }

    public function payTypes(): BelongsTo 
    {
        return $this->belongsTo(PayType::class,'pay_type_id');
    }
}
