<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProfileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $uid = $this->id ?? null;
        $full_name = $this->full_name ?? null;
        $first_name = $this->first_name ?? null;
        $last_name = $this->last_name ?? null;
        $user_name = $this->user_name ?? null;
        $email = $this->email ?? null;
        $gender = $this->userDetailInfo?->gender ?? null;
        $phone_number = $this->userDetailInfo?->phone_number ?? null;
        $pitcher = $this->getUserPic() ?? null;

        $dob = $this->userDetailInfo?->dob ?? null;
        $address = $this->userDetailInfo?->address ?? null;
        $city = $this->userDetailInfo?->city ?? null;
        $state = $this->userDetailInfo?->state_province ?? null;
        $zip_code = $this->userDetailInfo?->zip_code ?? null;
        $drivers_license_no = $this->userDetailInfo?->drivers_license_no ?? null;
        $ssn = $this->userDetailInfo?->ssn ?? null;
        $company_name = $this->userDetailInfo?->company_name ?? null;


        $role_name = $this->type ?? null;

        $response = [
            'uid' => $uid,
            'full_name' => $full_name,
            'first_name' => $first_name,
            'last_name' => $last_name,
            'user_name' => $user_name,
            'email' => $email,
            'gender' => $gender,
            'phone_number' => $phone_number,
            'pitcher' => $pitcher,
        ];

          if($role_name === 'Agent'){
            $response['company_name'] = $company_name;
        }

        if($role_name === 'Driver'){
            $response['drivers_license_no'] = $drivers_license_no;
            $response['ssn'] = $ssn;
            $response['dob'] = $dob;
            $response['address'] = $address;
            $response['city'] = $city;
            $response['state'] = $state;
            $response['zip_code'] = $zip_code;
        }

        return $response;
    }
}
