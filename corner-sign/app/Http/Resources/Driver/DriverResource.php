<?php
// app/Http/Resources/Driver/DriverResource.php

namespace App\Http\Resources\Driver;

use Illuminate\Http\Resources\Json\JsonResource;

class DriverResource extends JsonResource
{
    public function toArray($request)
    {
        $baseData = [
            'uid' => $this->id,
            'order_no' => $this->order_id,
            'placement_pricing_uid' => $this->placement_pricing_id,
            'no_of_signs' => $this->no_of_signs,
            'charges' => $this->charges,
            'original_amount' => $this->original_amount,
            'instructions' => $this->instructions,
            'status' => $this->request_status,
            'cancelled_at' => $this->cancelled_at,
            'attachments' => $this->getAttachments(),
            'promo_code' => $this->promoCodeInfo?->title,
            'promo_code_amount' => $this->promo_code_amount,
            'signs_location' => json_decode($this->signs_location ?? '[]', true),
        ];

        switch ($this->request_status) {
            case 'Full Service':
                return array_merge($baseData, [
                    'open_house_address' => $this->open_house_address,
                    'open_house_address_lat_long' => json_decode($this->open_house_address_lat_long, true),
                    'open_house_address_date' => $this->open_house_address_date,
                    'open_house_address_time' => $this->open_house_address_time,
                    'open_house_address_sign_placement_time' => $this->open_house_address_sign_placement_time,
                    'signs_pick_up_address_from_agent' => $this->signs_pick_up_address_from_agent,
                    'signs_pick_up_address_from_agent_lat_long' => json_decode($this->signs_pick_up_address_from_agent_lat_long, true),
                    'signs_pick_up_address_from_agent_date' => $this->signs_pick_up_address_from_agent_date,
                    'signs_pick_up_address_from_agent_time' => $this->signs_pick_up_address_from_agent_time,
                    'signs_drop_off_address_to_agent' => $this->signs_drop_off_address_to_agent,
                    'signs_drop_off_address_to_agent_lat_long' => json_decode($this->signs_drop_off_address_to_agent_lat_long, true),
                    'signs_drop_off_address_to_agent_date' => $this->signs_drop_off_address_to_agent_date,
                    'signs_drop_off_address_to_agent_time' => $this->signs_drop_off_address_to_agent_time,
                    'signs_drop_off_address_to_agent_same_as_pick_up_address' => $this->signs_drop_off_address_to_agent_same_as_pick_up_address,
                ]);

            case 'Sign Pickup Only':
                return array_merge($baseData, [
                    'open_house_address' => $this->open_house_address,
                    'open_house_address_lat_long' => json_decode($this->open_house_address_lat_long, true),
                    'open_house_address_date' => $this->open_house_address_date,
                    'open_house_address_time' => $this->open_house_address_time,
                    'signs_pick_up_address_from_agent' => $this->signs_pick_up_address_from_agent,
                    'signs_pick_up_address_from_agent_lat_long' => json_decode($this->signs_pick_up_address_from_agent_lat_long, true),
                    'signs_pick_up_address_from_agent_date' => $this->signs_pick_up_address_from_agent_date,
                    'signs_pick_up_address_from_agent_time' => $this->signs_pick_up_address_from_agent_time,
                ]);

            case 'Sign Dropoff Only':
                return array_merge($baseData, [
                    // 'signs_pick_up_address_from_agent' => $this->signs_pick_up_address_from_agent,
                    // 'signs_pick_up_address_from_agent_lat_long' => json_decode($this->signs_pick_up_address_from_agent_lat_long, true),
                    // 'signs_pick_up_address_from_agent_date' => $this->signs_pick_up_address_from_agent_date,
                    // 'signs_pick_up_address_from_agent_time' => $this->signs_pick_up_address_from_agent_time,
                    'signs_drop_off_address_to_agent' => $this->signs_drop_off_address_to_agent,
                    'signs_drop_off_address_to_agent_lat_long' => json_decode($this->signs_drop_off_address_to_agent_lat_long, true),
                    'signs_drop_off_address_to_agent_date' => $this->signs_drop_off_address_to_agent_date,
                    'signs_drop_off_address_to_agent_time' => $this->signs_drop_off_address_to_agent_time,
                ]);

            default:
                return $baseData;
        }
    }

    protected function getAttachments()
    {
        $orderAttachments = json_decode($this->attachments ?? '[]', true);
        return array_map(function ($orderAttachment) {
            return $this->getOrderPic($orderAttachment);
        }, $orderAttachments ?: []);
    }
}
