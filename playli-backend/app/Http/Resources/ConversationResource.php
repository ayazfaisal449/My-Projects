<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ConversationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'title' => $this->title,
            'display_title' => $this->display_title,
            'is_active' => $this->is_active,
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
            
            // Relationships
            'created_by' => [
                'id' => $this->createdBy->id,
                'name' => $this->createdBy->name,
                'profile_picture' => $this->createdBy->profile_picture,
            ],
            
            'participants' => UserResource::collection($this->whenLoaded('participants')),
            'participant_count' => $this->when($this->relationLoaded('participants'), $this->participants->count()),
            
            'conversable' => $this->when($this->conversable, [
                'id' => $this->conversable->id,
                'title' => $this->conversable->title ?? $this->conversable->name,
                'type' => class_basename($this->conversable_type),
            ]),
            
            'last_message' => $this->when($this->relationLoaded('lastMessage') && $this->lastMessage, [
                'id' => $this->lastMessage->id,
                'content' => $this->lastMessage->short_content,
                'type' => $this->lastMessage->type,
                'created_at' => $this->lastMessage->created_at->toISOString(),
                'sender' => [
                    'id' => $this->lastMessage->sender->id,
                    'name' => $this->lastMessage->sender->name,
                    'profile_picture' => $this->lastMessage->sender->profile_picture,
                ],
            ]),
            
            'last_message_time' => $this->last_message_time->toISOString(),
            
            // Computed attributes
            'unread_count' => $this->when(isset($this->unread_count), $this->unread_count),
            'can_send_message' => $this->when($request->user(), function () use ($request) {
                return $this->canSendMessage($request->user()->id);
            }),
            'is_admin' => $this->when($request->user(), function () use ($request) {
                return $this->isAdmin($request->user()->id);
            }),
        ];
    }
}
