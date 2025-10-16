<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventBoost extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'user_id',
        'boost_plan_id',
        'boost_subscription_id',
        'starts_at',
        'ends_at',
        'status',
        'boost_priority',
        'boost_metadata',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'boost_priority' => 'integer',
        'boost_metadata' => 'array',
    ];

    // Relationships
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function boostPlan()
    {
        return $this->belongsTo(BoostPlan::class);
    }

    public function boostSubscription()
    {
        return $this->belongsTo(BoostSubscription::class);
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
                    ->where('starts_at', '<=', now())
                    ->where('ends_at', '>', now());
    }

    public function scopeByPriority($query, $priority)
    {
        return $query->where('boost_priority', $priority);
    }

    public function scopeHighPriority($query)
    {
        return $query->where('boost_priority', '>=', 5);
    }

    public function scopeByEvent($query, $eventId)
    {
        return $query->where('event_id', $eventId);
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
        return $this->status === 'expired' || ($this->ends_at && $this->ends_at->isPast());
    }

    public function getIsValidAttribute()
    {
        return $this->is_active && !$this->is_expired;
    }

    public function getDaysRemainingAttribute()
    {
        if (!$this->ends_at) {
            return null;
        }
        return max(0, now()->diffInDays($this->ends_at, false));
    }

    public function getPriorityLabelAttribute()
    {
        if ($this->boost_priority >= 8) return 'Premium';
        if ($this->boost_priority >= 5) return 'High';
        if ($this->boost_priority >= 3) return 'Medium';
        return 'Standard';
    }

    // Methods
    public function activate()
    {
        $this->update([
            'status' => 'active',
            'starts_at' => now(),
            'ends_at' => now()->addDays($this->boostPlan->boost_duration_days)
        ]);
    }

    public function cancel()
    {
        $this->update(['status' => 'cancelled']);
    }

    public function expire()
    {
        $this->update(['status' => 'expired']);
    }

    public function extend($days)
    {
        $this->update([
            'ends_at' => $this->ends_at ? $this->ends_at->addDays($days) : now()->addDays($days)
        ]);
    }

    public function updatePriority($priority)
    {
        $this->update(['boost_priority' => $priority]);
    }

    public function addMetadata($key, $value)
    {
        $metadata = $this->boost_metadata ?? [];
        $metadata[$key] = $value;
        $this->update(['boost_metadata' => $metadata]);
    }

    public function getMetadata($key, $default = null)
    {
        $metadata = $this->boost_metadata ?? [];
        return $metadata[$key] ?? $default;
    }
}
