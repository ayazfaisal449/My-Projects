<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    protected $fillable = [
        'user_id', 'provider', 'provider_payment_method_id',
        'brand', 'last4', 'expires_at', 'is_default',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'is_default' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(UserSubscription::class);
    }
}
