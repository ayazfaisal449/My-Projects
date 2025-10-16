<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrdersReviewResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $review_order_data = $this['review_order'];

        $order_no = $this['order_number'] ?? null;
        $open_house_address = $review_order_data['open_house_address'] ?? null;
        $open_house_address_lat_long = ['let' => $review_order_data['open_house_address_lat'], 'lng' => $review_order_data['open_house_address_lng']] ?? null;
        $open_house_address_date = $review_order_data['open_house_address_date'] ?? null;
        $open_house_address_time = $review_order_data['open_house_address_time'] ?? null;
        $open_house_address_sign_placement_time = $review_order_data['open_house_address_sign_placement_time'] ?? null;
        $signs_pick_up_address_from_agent = $review_order_data['signs_pick_up_address_from_agent'] ?? null;
        $signs_pick_up_address_from_agent_lat_long = ['let' => $review_order_data['signs_pick_up_address_from_agent_lat'], 'lng' => $review_order_data['signs_pick_up_address_from_agent_lng']] ?? null;
        $signs_pick_up_address_from_agent_date = $review_order_data['signs_pick_up_address_from_agent_date'] ?? null;
        $signs_pick_up_address_from_agent_time = $review_order_data['signs_pick_up_address_from_agent_time'] ?? null;
        $signs_drop_off_address_to_agent = $review_order_data['signs_drop_off_address_to_agent'] ?? null;
        $signs_drop_off_address_to_agent_lat_long = ['let' => $review_order_data['signs_drop_off_address_to_agent_lat'], 'lng' => $review_order_data['signs_drop_off_address_to_agent_lng']] ?? null;
        $signs_drop_off_address_to_agent_date = $review_order_data['signs_drop_off_address_to_agent_date'] ?? null;
        $signs_drop_off_address_to_agent_time = $review_order_data['signs_drop_off_address_to_agent_time'] ?? null;
        $signs_drop_off_address_to_agent_same_as_pick_up_address = null;
        $placement_pricing_id = $review_order_data['placement_pricing_id'] ?? null;
        $no_of_signs = $review_order_data['no_of_signs'] ?? null;
        $charges = $this['order_price'] ?? null;
        $original_amount = $this['order_price'] ?? null;
        $promo_code = $review_order_data->promoCodeInfo?->title ?? null;
        $promo_code_amount = $review_order_data['promo_code_amount'] ?? null;
        $signs_location = $review_order_data['signs_location'] ?? null;
        $instructions = $review_order_data['instructions'] ?? null;
        $attachments = $review_order_data['order_attachments'] ?? null;
        $dynamic_pricing = $this['dynamic_pricing'] ?? null;

        return [
            'order_no' => $order_no,
            'open_house_address' => $open_house_address,
            'open_house_address_lat_long' => $open_house_address_lat_long,
            'open_house_address_date' => $open_house_address_date,
            'open_house_address_time' => $open_house_address_time,
            'open_house_address_sign_placement_time' => $open_house_address_sign_placement_time,
            'signs_pick_up_address_from_agent' => $signs_pick_up_address_from_agent,
            'signs_pick_up_address_from_agent_lat_long' => $signs_pick_up_address_from_agent_lat_long,
            'signs_pick_up_address_from_agent_date' => $signs_pick_up_address_from_agent_date,
            'signs_pick_up_address_from_agent_time' => $signs_pick_up_address_from_agent_time,
            'signs_drop_off_address_to_agent' => $signs_drop_off_address_to_agent,
            'signs_drop_off_address_to_agent_lat_long' => $signs_drop_off_address_to_agent_lat_long,
            'signs_drop_off_address_to_agent_date' => $signs_drop_off_address_to_agent_date,
            'signs_drop_off_address_to_agent_time' => $signs_drop_off_address_to_agent_time,
            'signs_drop_off_address_to_agent_same_as_pick_up_address' => $signs_drop_off_address_to_agent_same_as_pick_up_address,
            'placement_pricing_uid' => $placement_pricing_id,
            'no_of_signs' => $no_of_signs,
            'charges' => $charges,
            'original_amount' => $original_amount,
            'promo_code' => $promo_code,
            'promo_code_amount' => $promo_code_amount,
            'signs_location' => $signs_location,
            'attachments' => $attachments,
            'instructions' => $instructions,
            'dynamic_pricing' => $dynamic_pricing,
        ];
    }
}
