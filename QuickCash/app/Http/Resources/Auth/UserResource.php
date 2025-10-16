<?php
namespace App\Http\Resources\Auth;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\File;

class UserResource extends JsonResource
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
            'name'                 => $this->first_name . ' ' . $this->last_name,
            'first_name'           => $this->first_name,
            'last_name'            => $this->last_name,
            'email'                => $this->email,
            'phone'                => $this->phone,
            'status'               => $this->status,
            'profile_picture'      => $profile_picture_url,
            'business_information' => $this->whenLoaded('businessInformation', function () {
                return [
                    'business_name' => $this->businessInformation->business_name,
                    'type'          => $this->businessInformation->type,
                    'address'       => $this->businessInformation->address,
                    'city'          => $this->businessInformation->city,
                    'state'         => $this->businessInformation->state,
                    'zip_code'      => $this->businessInformation->zip_code,
                    'country'       => $this->businessInformation->country,
                ];
            }),
            'created_at'           => $this->created_at->toDateTimeString(),
            'updated_at'           => $this->updated_at->toDateTimeString(),
        ];
    }
}
