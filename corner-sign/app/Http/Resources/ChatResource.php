<?php
namespace App\Http\Resources;

use App\Models\Chat;
use Illuminate\Http\Resources\Json\JsonResource;

class ChatResource extends JsonResource
{

    public function toArray($request)
    {
        $ticket = $this->ticket;

        // Determine sender type
        $senderIsAgent = $ticket->agent_id === $this->sender_id;
        $senderIsDriver = $ticket->driver_id === $this->sender_id;

        // Determine receiver type
        $receiverIsAgent = $ticket->agent_id === $this->reciever_id;
        $receiverIsDriver = $ticket->driver_id === $this->reciever_id;

        $sender = $senderIsAgent ? $ticket->agent : $ticket->driver;
        $receiver = $receiverIsAgent ? $ticket->agent : $ticket->driver;

        return [
            'id' => $this->id,
            'message' => $this->message,
            'message_at' => $this->message_at,

            'sender' => [
                'id' => $this->sender_id,
                'type' => $senderIsAgent ? 'Agent' : 'Driver',
                'name' => $sender?->full_name ?? 'N/A',
                'profile_image' => $sender?->getUserPic() ?? asset('portal/assets/img/no-image.png'),
            ],

            'receiver' => [
                'id' => $this->reciever_id,
                'type' => $receiverIsAgent ? 'Agent' : 'Driver',
                'name' => $receiver?->full_name ?? 'N/A',
                'profile_image' => $receiver?->getUserPic() ?? asset('portal/assets/img/no-image.png'),
            ],

            'order' => [
                'id' => $this->order_id,
                'name' => optional($this->order)->open_house_address,
                'status' => optional($this->order)->status,
            ],
        ];
    }

    public function sentMessages()
    {
        return $this->hasMany(Chat::class, 'sender_id');
    }

    public function receivedMessages()
    {
        return $this->hasMany(Chat::class, 'reciever_id');
    }
}
