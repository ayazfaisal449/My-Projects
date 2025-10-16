<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class PaySchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'company_id',
        'created_by',
        'have_paid',
        'payroll_frequency',
        'paycheck_date',
        'pay_start_date',
        'pay_end_date',
        'upcoming_payroll',
        'status',
    ];

    protected $casts = [
        'paycheck_date'     => 'date:Y-m-d',
        'pay_start_date'    => 'date:Y-m-d',
        'pay_end_date'      => 'date:Y-m-d',

    ];

     // Accessors for formatted dates
     public function payCheckDate(): Attribute
     {
         return Attribute::get(fn ($value) => $value ? \Carbon\Carbon::parse($value)->format('j-M-Y') : null);
     }
     public function payStartDate(): Attribute
     {
         return Attribute::get(fn ($value) => $value ? \Carbon\Carbon::parse($value)->format('j-M-Y') : null);
     }

     public function payEndDate(): Attribute
     {
         return Attribute::get(fn ($value) => $value ? \Carbon\Carbon::parse($value)->format('j-M-Y') : null);
     }
}

