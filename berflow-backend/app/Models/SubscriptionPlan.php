<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'price', 'interval', 'interval_count',
        'trial_days', 'is_active', 'features', 'plan_type', 'stripe_price_id', 'paypal_plan_id',
    ];

    protected $casts = [
        'price'          => 'decimal:2',
        'is_active'      => 'boolean',
        'features'       => 'array',
        'trial_days'     => 'integer',
        'interval_count' => 'integer',
    ];

    public function subscriptions()
    {
        return $this->hasMany(UserSubscription::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForRole($query, $role)
    {
        return $query->where('plan_type', $role)->orWhere('plan_type', 'all');
    }

    public function getFormattedPriceAttribute()
    {
        return '$' . number_format($this->price, 2);
    }

    public function getIntervalTextAttribute()
    {
        $text = $this->interval_count > 1 ? $this->interval_count . ' ' : '';
        $text .= $this->interval;
        return $this->interval_count > 1 ? $text . 's' : $text;
    }
}
