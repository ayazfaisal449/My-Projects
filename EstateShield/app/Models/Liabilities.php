<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Liabilities extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'trust_id',
        'name',
        'loan_owned',
        'address',
        'telephone',
        'account_number',
        'outstanding_balance',
        'monthly_payment',
        'payoff_date',
        'type',
        'description',
    ];
}
