<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BoostPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'boost_quota',
        'boost_duration_days',
        'price',
        'currency',
        'is_featured',
        'status',
        'created_by',
        'sort_order',
    ];

    protected $casts = [
        'boost_quota' => 'integer',
        'boost_duration_days' => 'integer',
        'price' => 'decimal:2',
        'is_featured' => 'boolean',
        'sort_order' => 'integer',
    ];

    // Relationships
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function subscriptions()
    {
        return $this->hasMany(BoostSubscription::class);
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

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeByPrice($query, $minPrice = 0, $maxPrice = null)
    {
        $query->where('price', '>=', $minPrice);
        if ($maxPrice !== null) {
            $query->where('price', '<=', $maxPrice);
        }
        return $query;
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc')->orderBy('price', 'asc');
    }

    // Accessors
    public function getFormattedPriceAttribute()
    {
        return $this->currency . ' ' . number_format($this->price, 2);
    }

    public function getDurationTextAttribute()
    {
        if ($this->boost_duration_days === 1) {
            return '1 day';
        }
        return $this->boost_duration_days . ' days';
    }

    public function getQuotaTextAttribute()
    {
        if ($this->boost_quota === 1) {
            return '1 boost';
        }
        return $this->boost_quota . ' boosts';
    }

    // Methods
    public function isActive()
    {
        return $this->status === 'active';
    }

    public function isFeatured()
    {
        return $this->is_featured;
    }

    public function canBePurchased()
    {
        return $this->isActive();
    }

    public function getDailyPrice()
    {
        if ($this->boost_duration_days === 0) {
            return 0;
        }
        return $this->price / $this->boost_duration_days;
    }
}
