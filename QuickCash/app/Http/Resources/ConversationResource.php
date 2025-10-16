<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ConversationResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'             => $this->id,
            'initiator_id'   => $this->initiator_id,
            'participant_id' => $this->participant_id,
            'initiator'      => [
                'id'              => $this->initiator->id,
                'first_name'      => $this->initiator->first_name,
                'last_name'       => $this->initiator->last_name,
                'profile_picture' => $this->initiator->profile_picture
                ? url("portal/assets/upload/profile-images/{$this->initiator->profile_picture}")
                : null,
            ],
            'participant'    => [
                'id'              => $this->participant->id,
                'first_name'      => $this->participant->first_name,
                'last_name'       => $this->participant->last_name,
                'profile_picture' => $this->participant->profile_picture
                ? url("portal/assets/upload/profile-images/{$this->participant->profile_picture}")
                : null,
            ],
            'unread_count'   => $this->messages()
                ->where('receiver_id', auth()->id())
                ->where('is_read', false)
                ->count(),
            'last_message'   => $this->lastMessage ? [
                'id'         => $this->lastMessage->id,
                'message'    => $this->lastMessage->message,
                'created_at' => $this->lastMessage->created_at->toDateTimeString(),
            ] : null,
            'created_at'     => $this->created_at->toDateTimeString(),
        ];
    }
}
