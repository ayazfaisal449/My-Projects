<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'order_id',
        'open_house_address',
        'open_house_address_lat_long',
        'open_house_address_date',
        'open_house_address_time',
        'open_house_address_sign_placement_time',
        'signs_pick_up_address_from_agent',
        'signs_pick_up_address_from_agent_lat_long',
        'signs_pick_up_address_from_agent_date',
        'signs_pick_up_address_from_agent_time',
        'signs_drop_off_address_to_agent',
        'signs_drop_off_address_to_agent_lat_long',
        'signs_drop_off_address_to_agent_date',
        'signs_drop_off_address_to_agent_time',
        'signs_drop_off_address_to_agent_same_as_pick_up_address',
        'placement_pricing_id',
        'no_of_signs',
        'charges',
        'original_amount',
        'promo_code_id',
        'promo_code_amount',
        'signs_location',
        'attachments',
        'instructions',
        'request_status',
        'status',
        'cancelled_at',
        'added_by',
        'sign_placed',
        'sign_dropoff',
        // New dynamic sign fields
        'agent_requested_sign_count',
        'additional_sign_count',
        'additional_cost',
        'total_calculated_price'
    ];


    public function getOrderPic($attachment): string
    {
        $picturePath = public_path("portal/assets/upload/order-images/{$attachment}");

        if (!empty($attachment) && File::exists($picturePath)) {
            return asset("portal/assets/upload/order-images/{$attachment}");
        }

        return asset('portal/assets/img/no-attachment.png');
    }

    public function userInfo(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    public function promoCodeInfo(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(PromoCode::class, 'promo_code_id');
    }

    public function orderRequest()
    {
        return $this->hasOne(OrderRequest::class, 'order_id', 'id');
    }

    public function paymentHistory()
    {
        return $this->hasOne(PaymentHistory::class, 'order_id', 'id');
    }

    public function chatTickets()
    {
        return $this->hasMany(ChatTicket::class, 'order_id');
    }

    // protected $casts = [
    //     'open_house_address_lat_long' => 'array',
    //     'signs_pick_up_address_from_agent_lat_long' => 'array',
    //     'signs_drop_off_address_to_agent_lat_long' => 'array',
    //     'signs_location' => 'array',
    //     'attachments' => 'array',
    //     'sign_placed' => 'array',
    //     'sign_dropoff' => 'array',
    // ];
    //Availble Orders for Driver
    public function isAvailable(): bool
    {
        // Check if there's no order request OR if accepted_at is null
        $isRequestAvailable = !$this->orderRequest || $this->orderRequest->accepted_at === null;

        // Check if the order status is not "Cancelled"
        $isOrderNotCancelled = $this->status !== 'Cancelled'; // Adjust if your status is different

        return $isRequestAvailable && $isOrderNotCancelled;
    }


    public function scopeAvailable($query)
    {
        return $query->where(function ($q) {
            // $q->where('status', 'Cancelled')
            $q->Where(function ($subQuery) {
                $subQuery->where('request_status', 'Pending')
                    ->where('status', '!=', 'Cancelled')  // add this condition to exclude cancelled orders
                    ->whereDoesntHave('orderRequest', function ($q) {
                        $q->whereNotNull('accepted_at');
                    });
            });
        });
    }

    public function placementPricing()
    {
        return $this->belongsTo(PlacementPricing::class, 'placement_pricing_id');
    }

    protected function openHouseAddressTime(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? Carbon::parse($value)->format('h:i A') : null,
        );
    }

    protected function openHouseAddressSignPlacementTime(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? Carbon::parse($value)->format('h:i A') : null,
        );
    }

    protected function signsPickUpAddressFromAgentTime(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? Carbon::parse($value)->format('h:i A') : null,
        );
    }

    protected function signsDropOffAddressToAgentTime(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? Carbon::parse($value)->format('h:i A') : null,
        );
    }

    /**
     * Get the total price including additional costs
     */
    public function getTotalPriceAttribute(): float
    {
        $basePrice = $this->placementPricing ? $this->placementPricing->total_cost : 0;
        $additionalCost = $this->additional_cost ?? 0;
        
        return $basePrice + $additionalCost;
    }

    /**
     * Calculate additional cost based on extra signs
     */
    public function calculateAdditionalCost(int $extraSigns): float
    {
        return $extraSigns * 10.00; // $10 per additional sign
    }

    /**
     * Get the base sign count from placement pricing
     */
    public function getBaseSignCountAttribute(): array
    {
        if (!$this->placementPricing) {
            return ['min' => 0, 'max' => 0];
        }

        return [
            'min' => $this->placementPricing->min_signs,
            'max' => $this->placementPricing->max_signs
        ];
    }

    /**
     * Check if agent requested more signs than base limit
     */
    public function hasAdditionalSigns(): bool
    {
        $baseMax = $this->getBaseSignCountAttribute()['max'];
        return $this->agent_requested_sign_count > $baseMax;
    }

    /**
     * Get the number of additional signs beyond base limit
     */
    public function getAdditionalSignsCount(): int
    {
        $baseMax = $this->getBaseSignCountAttribute()['max'];
        return max(0, ($this->agent_requested_sign_count ?? 0) - $baseMax);
    }

    /**
     * Validate sign count against placement pricing limits
     */
    public function validateSignCount(): array
    {
        $errors = [];
        
        if (!$this->placementPricing) {
            $errors[] = 'No placement pricing selected';
            return $errors;
        }

        $baseCount = $this->getBaseSignCountAttribute();
        $requestedCount = $this->agent_requested_sign_count ?? 0;

        if ($requestedCount < $baseCount['min']) {
            $errors[] = "Minimum {$baseCount['min']} signs required for this placement tier";
        }

        if ($requestedCount > $baseCount['max'] + 10) { // Allow up to 10 additional signs
            $errors[] = "Maximum " . ($baseCount['max'] + 10) . " signs allowed (base: {$baseCount['max']} + 10 additional)";
        }

        return $errors;
    }
}
