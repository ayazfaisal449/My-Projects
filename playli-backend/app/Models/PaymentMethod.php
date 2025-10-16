<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'provider',
        'provider_payment_method_id',
        'details',
        'is_default',
        'is_active',
        'last_used_at',
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'is_active' => 'boolean',
        'last_used_at' => 'datetime',
        'details' => 'array',
    ];

    protected $hidden = [
        'details',
        'provider_payment_method_id',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByProvider($query, $provider)
    {
        return $query->where('provider', $provider);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeRecentlyUsed($query, $days = 90)
    {
        return $query->where('last_used_at', '>=', now()->subDays($days));
    }

    // Accessors
    public function getIsActiveAttribute()
    {
        return $this->attributes['is_active'];
    }

    public function getIsDefaultAttribute()
    {
        return $this->attributes['is_default'];
    }

    public function getTypeLabelAttribute()
    {
        return ucfirst(str_replace('_', ' ', $this->type));
    }

    public function getProviderLabelAttribute()
    {
        return ucfirst($this->provider);
    }

    public function getMaskedDetailsAttribute()
    {
        if ($this->type === 'card') {
            $cardNumber = $this->details['card_number'] ?? '';
            if (strlen($cardNumber) >= 4) {
                return '**** **** **** ' . substr($cardNumber, -4);
            }
        }
        return '****';
    }

    public function getCardBrandAttribute()
    {
        if ($this->type === 'card') {
            return $this->details['brand'] ?? 'Unknown';
        }
        return null;
    }

    public function getExpiryDateAttribute()
    {
        if ($this->type === 'card') {
            $month = $this->details['exp_month'] ?? '';
            $year = $this->details['exp_year'] ?? '';
            if ($month && $year) {
                return $month . '/' . $year;
            }
        }
        return null;
    }

    // Methods
    public function activate()
    {
        $this->update(['is_active' => true]);
    }

    public function deactivate()
    {
        $this->update(['is_active' => false]);
    }

    public function setAsDefault()
    {
        // Remove default from other payment methods of the same user
        $this->user->paymentMethods()
                   ->where('id', '!=', $this->id)
                   ->update(['is_default' => false]);

        $this->update(['is_default' => true]);
    }

    public function markAsUsed()
    {
        $this->update(['last_used_at' => now()]);
    }

    public function canBeDeleted()
    {
        return $this->payments()->count() === 0;
    }

    public function getDisplayName()
    {
        if ($this->type === 'card') {
            return $this->card_brand . ' ending in ' . substr($this->details['card_number'] ?? '', -4);
        }
        
        if ($this->type === 'paypal') {
            return 'PayPal';
        }
        
        return $this->type_label;
    }

    public function isExpired()
    {
        if ($this->type === 'card') {
            $month = $this->details['exp_month'] ?? 0;
            $year = $this->details['exp_year'] ?? 0;
            
            if ($month && $year) {
                $expiryDate = \Carbon\Carbon::createFromDate($year, $month, 1)->endOfMonth();
                return $expiryDate->isPast();
            }
        }
        return false;
    }
}
