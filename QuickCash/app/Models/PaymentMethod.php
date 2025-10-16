<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentMethod extends Model
{
   protected $fillable = [
     'payment_method',
     'card_number',
     'expiry_month',
     'expiry_date',
     'cvv',
     'country',
     'zip_code',
    ];

    public function user(): BelongsTo 
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
