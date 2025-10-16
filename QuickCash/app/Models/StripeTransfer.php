<?php
// app/Models/StripeTransfer.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StripeTransfer extends Model
{
    use HasFactory;

    protected $fillable = [
        'payment_id',
        'user_id',
        'stripe_transfer_id',
        'destination_account',
        'amount',
        'currency',
        'status',
        'metadata',
        'failure_reason',
        'transferred_at',
        'transfer_type',
    ];

    protected $casts = [
        'amount'         => 'decimal:2',
        'metadata'       => 'array',
        'transferred_at' => 'datetime',
    ];

    /**
     * Get the payment that this transfer belongs to
     */
    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    /**
     * Get the user that this transfer belongs to
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the stripe account for this transfer
     */
    public function stripeAccount()
    {
        return $this->belongsTo(StripeAccount::class, 'destination_account', 'account_id');
    }

    /**
     * Scope for successful transfers
     */
    public function scopeSuccessful($query)
    {
        return $query->where('status', 'paid');
    }

    /**
     * Scope for pending transfers
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for failed transfers
     */
    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    /**
     * Get formatted amount
     */
    public function getFormattedAmountAttribute()
    {
        return '$' . number_format($this->amount, 2);
    }

    /**
     * Get status badge class
     */
    public function getStatusBadgeClassAttribute()
    {
        return match ($this->status) {
            'paid' => 'success',
            'pending' => 'warning',
            'failed', 'canceled' => 'danger',
            default              => 'secondary'
        };
    }
}
