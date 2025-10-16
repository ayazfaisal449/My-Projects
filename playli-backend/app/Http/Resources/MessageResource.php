<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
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
            'content' => $this->content,
            'formatted_content' => $this->formatted_content,
            'short_content' => $this->short_content,
            'type' => $this->type,
            'is_edited' => $this->is_edited,
            'edited_at' => $this->when($this->is_edited, $this->edited_at?->toISOString()),
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
            
            // Relationships
            'sender' => [
                'id' => $this->sender->id,
                'name' => $this->sender->name,
                'profile_picture' => $this->sender->profile_picture,
            ],
            
            'conversation' => [
                'id' => $this->conversation_id,
                'type' => $this->conversation->type,
                'title' => $this->conversation->display_title,
            ],
            
            'attachments' => MessageAttachmentResource::collection($this->whenLoaded('attachments')),
            'attachment_count' => $this->when($this->relationLoaded('attachments'), $this->attachments->count()),
            'has_attachments' => $this->has_attachments,
            
            // Read status
            'is_read' => $this->when($this->relationLoaded('reads'), function () {
                return $this->reads->isNotEmpty();
            }),
            'read_at' => $this->when($this->relationLoaded('reads') && $this->reads->isNotEmpty(), function () {
                return $this->reads->first()->read_at->toISOString();
            }),
            'read_count' => $this->read_count,
            'unread_count' => $this->unread_count,
            
            // Computed attributes
            'is_text' => $this->is_text,
            'is_image' => $this->is_image,
            'is_file' => $this->is_file,
            
            // Permissions
            'can_edit' => $this->when($request->user(), function () use ($request) {
                return $this->canBeEditedBy($request->user()->id);
            }),
            'can_delete' => $this->when($request->user(), function () use ($request) {
                return $this->canBeDeletedBy($request->user()->id);
            }),
        ];
    }
}
