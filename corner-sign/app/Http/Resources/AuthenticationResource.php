<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Request;

/**
 * @method getUserPic()
 * @method getRoleNames()
 * @method getRoleName()
 */
class AuthenticationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray(Request $request): array|\JsonSerializable|\Illuminate\Contracts\Support\Arrayable
    {
        $id =  $this->id ?? null;
        $first_name = $this->first_name ?? null;
        $last_name = $this->last_name ?? null;
        $user_name = $this->user_name ?? null;
        $email = $this->email ?? null;
        $company_name = $this->userDetailInfo?->company_name ?? null;
        $phone_number = $this->userDetailInfo?->phone_number ?? null;
        $drivers_license_no = $this->userDetailInfo?->drivers_license_no ?? null;
        $ssn = $this->userDetailInfo?->ssn ?? null;
        $role_name =  $this->type ?? null;
        $token = $this->token ?? null;
        $profile = $this->getUserPic() ?? null;

        $response = [
            'uid' => $id,
            'first_name' => $first_name,
            'last_name' => $last_name,
            'user_name' => $user_name,
            'email' => $email,
            'phone_number' => $phone_number,
        ];

        if($role_name == 'Agent'){
            $response['company_name'] = $company_name;
        }

        if($role_name == 'Driver'){
            $response['drivers_license_no'] = $drivers_license_no;
            $response['ssn'] = $ssn;
        }

        $response['profile'] = $profile;
        $response['role'] = $role_name;
        $response['token'] = $token;

        return $response;
    }
}
