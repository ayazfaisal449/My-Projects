<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\File;

class UserProfileResource extends JsonResource
{
    public function toArray($request)
    {
        $profile_picture     = $this->profile_picture ?? null;
        $profile_picture_url = null;

        if (! empty($profile_picture)) {
            $picturePath = public_path("portal/assets/upload/profile-images/{$profile_picture}");
            if (File::exists($picturePath)) {
                $profile_picture_url = asset("portal/assets/upload/profile-images/{$profile_picture}");
            }
        }
        return [
            'id'                   => $this->id,
            'name'                 => $this->full_name,
            'email'                => $this->email,
            'phone'                => $this->phone,
            'profile_picture'      => $profile_picture_url,
            'business_information' => $this->whenLoaded('businessInformation', [
                'city'    => $this->businessInformation->city,
                'state'   => $this->businessInformation->state,
                'country' => $this->businessInformation->country,
            ]),
            'created_at'           => $this->created_at,
            'updated_at'           => $this->updated_at,
        ];
    }
}
