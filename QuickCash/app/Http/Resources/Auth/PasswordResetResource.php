<?php
namespace App\Http\Resources\Auth;

use Illuminate\Http\Resources\Json\JsonResource;

class PasswordResetResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'email'      => $this->email,
            'expires_at' => $this->created_at->addMinutes(15)->toDateTimeString(),
            'token'      => $this->whenNotNull($this->token),
        ];
    }
}
