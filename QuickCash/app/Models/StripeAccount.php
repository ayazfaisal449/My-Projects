<?php
// app/Models/StripeAccount.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StripeAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'account_id',
        'charges_enabled',
        'payouts_enabled',
        'requirements',
        'status',
    ];

    protected $casts = [
        'requirements'    => 'array',
        'charges_enabled' => 'boolean',
        'payouts_enabled' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getIsEnabledAttribute()
    {
        return $this->charges_enabled && $this->payouts_enabled;
    }
}
