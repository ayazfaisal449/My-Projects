<?php
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrdersResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        // Initialize variables with default values
        $fullService_fee_tip = null;
        $pickup_fee_tip      = null;
        $dropoff_fee_tip     = null;

        $uid                                                     = $this->id ?? null;
        $order_no                                                = $this->order_id ?? null;
        $open_house_address                                      = $this->open_house_address ?? null;
        $open_house_address_lat_long                             = json_decode($this->open_house_address_lat_long ?? [], true) ?? null;
        $open_house_address_date                                 = $this->open_house_address_date ?? null;
        $open_house_address_time                                 = $this->open_house_address_time ?? null;
        $open_house_address_sign_placement_time                  = $this->open_house_address_sign_placement_time ?? null;
        $signs_pick_up_address_from_agent                        = $this->signs_pick_up_address_from_agent ?? null;
        $signs_pick_up_address_from_agent_lat_long               = json_decode($this->signs_pick_up_address_from_agent_lat_long ?? [], true) ?? null;
        $signs_pick_up_address_from_agent_date                   = $this->signs_pick_up_address_from_agent_date ?? null;
        $signs_pick_up_address_from_agent_time                   = $this->signs_pick_up_address_from_agent_time ?? null;
        $signs_drop_off_address_to_agent                         = $this->signs_drop_off_address_to_agent ?? null;
        $signs_drop_off_address_to_agent_lat_long                = json_decode($this->signs_drop_off_address_to_agent_lat_long ?? [], true) ?? null;
        $signs_drop_off_address_to_agent_date                    = $this->signs_drop_off_address_to_agent_date ?? null;
        $signs_drop_off_address_to_agent_time                    = $this->signs_drop_off_address_to_agent_time ?? null;
        $signs_drop_off_address_to_agent_same_as_pick_up_address = json_decode($this->signs_drop_off_address_to_agent_same_as_pick_up_address ?? [], true) ?? null;
        $placement_pricing_id                                    = $this->placement_pricing_id ?? null;
        $no_of_signs                                             = $this->no_of_signs ?? null;
        $charges                                                 = $this->charges ?? null;
        $original_amount                                         = $this->original_amount ?? null;
        $promo_code                                              = $this->promoCodeInfo?->title ?? null;
        $promo_code_amount                                       = $this->promo_code_amount ?? null;
        $signs_location                                          = json_decode($this->signs_location ?? [], true) ?? null;
        $instructions                                            = $this->instructions ?? null;
        $created_at                                              = $this->created_at ?? null;
        
        // Dynamic pricing fields
        $agent_requested_sign_count                              = $this->agent_requested_sign_count ?? null;
        $additional_sign_count                                   = $this->additional_sign_count ?? null;
        $additional_cost                                         = $this->additional_cost ?? null;
        $total_calculated_price                                  = $this->total_calculated_price ?? null;

        $orderAttachments = json_decode($this->attachments ?? [], true) ?? null;
        $review_feedback  = $this->review_feedback ?? null;

        $attachments = array_map(function ($orderAttachment) {
            return $this->getOrderPic($orderAttachment);
        }, $orderAttachments);

        // Decode the JSON strings and convert to array
        $signPlacedImages  = json_decode($this->sign_placed ?? '[]', true) ?? [];
        $signDropoffImages = json_decode($this->sign_dropoff ?? '[]', true) ?? [];
        // Process each image array to generate full URLs
        $processedSignPlaced = array_map(function ($image) {
            return $this->getOrderPic($image);
        }, $signPlacedImages);

        $processedSignDropoff = array_map(function ($image) {
            return $this->getOrderPic($image);
        }, $signDropoffImages);

        $request_status = $this->request_status ?? null;
        $status         = $this->status ?? null;
        // $next_status = $this->status+1 ?? null;
        $cancelled_at = $this->cancelled_at ?? null;
        $method       = $this->userInfo->stripe_customer_id ? 'stripe' :
        ($this->userInfo->paypal_customer_id ? 'paypal' : null);

        $statusFlow = [
            'Pending',
            'Started',
            'Signs Picked Up From Agent',
            'Signs Placed For Open House',
            'Review by Agent',
            'Approved By Agent',
            'Signs Dropped Off To Agent',
            'Completed',
            '',
        ];

        if ($this->orderRequest?->request_status === 'Sign Dropoff only') {
            $statusFlow = [
                'Pending',
                'Started',
                'Signs Dropped Off To Agent',
                'Completed',
                '',
            ];
        }

        $currentIndex = array_search($status, $statusFlow);

        // Special case: Review by Agent status can go back to Signs Placed For Open House
        if ($status === 'Review by Agent') {
            $futureStatus = 'Signs Placed For Open House';
        } else {
            $futureStatus = $statusFlow[$currentIndex + 1] ? $statusFlow[$currentIndex + 1] : null;
        }

        $penalty = strtolower($this->paymentHistory?->type) === 'penalty' ? '$10' : null;

        $tip        = $this->orderRequest->tip ?? null;
        $rating     = $this->orderRequest->rating ?? null;
        $comments   = $this->orderRequest->comments ?? null;
        $order_type = $this->orderRequest->order_type ?? null;

        // Placement Pricing Calculations
        $placementPricing = $this->placementPricing;
        $pickupOnlyPay    = $placementPricing->drivers_pay > 0 ? $placementPricing->drivers_pay / 2 : 0.0;
        $dropoffOnlyPay   = $placementPricing->drivers_pay > 0 ? $placementPricing->drivers_pay / 2 : 0.0;
        $allAssetGross    = $placementPricing->total_cost - ($pickupOnlyPay + $dropoffOnlyPay);

        // Driver Pay fee + tip (use 0 if tip is null)

        if ($request_status === 'Full Service') {
            // Full Service Driver Fee + Tip
            $fullService_fee_tip = $placementPricing->drivers_pay + ($this->orderRequest->tip ?? 0) ?? null;
        } elseif ($request_status === 'Sign Pickup only') {
            // Sign Pickup Only Driver Fee + Tip
            $pickup_fee_tip = $pickupOnlyPay + ($this->orderRequest->tip ?? 0) ?? null;
        } elseif ($request_status === 'Sign Dropoff only') {
            // Sign Pickup Only Driver Fee + Tip
            $dropoff_fee_tip = $dropoffOnlyPay + ($this->orderRequest->tip ?? 0) ?? null;
        }

        // dd($fullService_fee_tip);

        return [
            'uid'                                                     => $uid,
            'userInfo'                                                => [
                'id'            => optional($this->userInfo)->id,
                'name'          => optional($this->userInfo)->full_name,
                'address'       => optional($this->userInfo)->email,
                'type'          => optional($this->userInfo)->type,
                'profile_image' => optional($this->userInfo)->getUserPic(),
            ],
            'order_no'                                                => $order_no,
            'open_house_address'                                      => $open_house_address,
            'open_house_address_lat_long'                             => $open_house_address_lat_long,
            'open_house_address_date'                                 => $open_house_address_date,
            'open_house_address_time'                                 => $open_house_address_time,
            'open_house_address_sign_placement_time'                  => $open_house_address_sign_placement_time,
            'signs_pick_up_address_from_agent'                        => $signs_pick_up_address_from_agent,
            'signs_pick_up_address_from_agent_lat_long'               => $signs_pick_up_address_from_agent_lat_long,
            'signs_pick_up_address_from_agent_date'                   => $signs_pick_up_address_from_agent_date,
            'signs_pick_up_address_from_agent_time'                   => $signs_pick_up_address_from_agent_time,
            'signs_drop_off_address_to_agent'                         => $signs_drop_off_address_to_agent,
            'signs_drop_off_address_to_agent_lat_long'                => $signs_drop_off_address_to_agent_lat_long,
            'signs_drop_off_address_to_agent_date'                    => $signs_drop_off_address_to_agent_date,
            'signs_drop_off_address_to_agent_time'                    => $signs_drop_off_address_to_agent_time,
            'signs_drop_off_address_to_agent_same_as_pick_up_address' => $signs_drop_off_address_to_agent_same_as_pick_up_address,
            'placement_pricing_uid'                                   => $placement_pricing_id,
            'no_of_signs'                                             => $no_of_signs,
            'charges'                                                 => $charges,
            'original_amount'                                         => $original_amount,
            'promo_code'                                              => $promo_code,
            'promo_code_amount'                                       => $promo_code_amount,
            'signs_location'                                          => $signs_location,
            'attachments'                                             => $attachments,
            'sign_placed_images'                                      => $processedSignPlaced,
            'sign_dropoff_images'                                     => $processedSignDropoff,
            'instructions'                                            => $instructions,
            'request_status'                                          => $request_status,
            'order_type'                                              => $order_type,
            'order_status'                                            => $status,
            'driver_tip'                                              => $tip,
            'driver_rating'                                           => $rating,
            'comments'                                                => $comments,
            'future_status'                                           => $futureStatus,
            'cancelled_at'                                            => $cancelled_at,
            'payment_method'                                          => $method,
            'penalty'                                                 => $penalty ?? null,
            'created_at'                                              => $created_at ?? null,
            'review_feedback'                                         => $status === 'Review by Agent' ? $review_feedback : null,

            // Placement Pricing Calculations
            'placement_pricing_details'                               => $placementPricing ? [
                'drivers_pay_percentage' => $placementPricing->drivers_pay ?? 0.0,
                'pickup_only_pay'        => number_format($pickupOnlyPay, 2),
                'dropoff_only_pay'       => number_format($dropoffOnlyPay, 2),
                'all_asset_gross'        => number_format($allAssetGross, 2),
                'fee_tips'               => [
                    'full_service_fee_tip' => number_format($fullService_fee_tip, 2),
                    'pickup_fee_tip'       => number_format($pickup_fee_tip, 2),
                    'dropoff_fee_tip'      => number_format($dropoff_fee_tip, 2),
                ],

            ] : null,

            // Dynamic pricing fields
            'agent_requested_sign_count'                              => $agent_requested_sign_count,
            'additional_sign_count'                                  => $additional_sign_count,
            'additional_cost'                                         => $additional_cost,
            'total_calculated_price'                                 => $total_calculated_price,
            'has_additional_signs'                                   => $additional_cost > 0,

        ];

    }
}
