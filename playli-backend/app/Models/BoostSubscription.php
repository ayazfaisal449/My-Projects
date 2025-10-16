<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BoostSubscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'boost_plan_id',
        'payment_id',
        'status',
        'starts_at',
        'expires_at',
        'remaining_boosts',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
        'remaining_boosts' => 'integer',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function boostPlan()
    {
        return $this->belongsTo(BoostPlan::class);
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    public function eventBoosts()
    {
        return $this->hasMany(EventBoost::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeExpired($query)
    {
        return $query->where('status', 'expired');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    public function scopeValid($query)
    {
        return $query->where('status', 'active')
                    ->where('expires_at', '>', now())
                    ->where('remaining_boosts', '>', 0);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    // Accessors
    public function getIsActiveAttribute()
    {
        return $this->status === 'active';
    }

    public function getIsExpiredAttribute()
    {
        return $this->status === 'expired' || ($this->expires_at && $this->expires_at->isPast());
    }

    public function getIsValidAttribute()
    {
        return $this->is_active && !$this->is_expired && $this->remaining_boosts > 0;
    }

    public function getDaysRemainingAttribute()
    {
        if (!$this->expires_at) {
            return null;
        }
        return max(0, now()->diffInDays($this->expires_at, false));
    }

    // Methods
    public function canBoost()
    {
        return $this->is_valid;
    }

    public function useBoost()
    {
        if ($this->canBoost()) {
            $this->decrement('remaining_boosts');
            
            if ($this->remaining_boosts <= 0) {
                $this->update(['status' => 'expired']);
            }
            
            return true;
        }
        return false;
    }

    public function extend($days)
    {
        $this->update([
            'expires_at' => $this->expires_at ? $this->expires_at->addDays($days) : now()->addDays($days)
        ]);
    }

    public function cancel()
    {
        $this->update(['status' => 'cancelled']);
    }

    public function activate()
    {
        $this->update([
            'status' => 'active',
            'starts_at' => now(),
            'expires_at' => now()->addDays($this->boostPlan->boost_duration_days)
        ]);
    }
}
