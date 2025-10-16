<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'age' => $this->age,
            'gender' => $this->gender,
            'bio' => $this->bio,
            'location' => $this->location,
            'profile_picture' => $this->profile_picture,
            'profile_picture_url' => $this->profile_picture_url,
            'avatar_path' => $this->avatar_path,
            'avatar_url' => $this->avatar_url,
            'preferences' => $this->preferences,
            'sport_type_ids' => $this->sport_type_ids,
            'is_active' => $this->is_active,
            'is_paid' => $this->is_paid,
            'signup_paid_at' => $this->signup_paid_at?->toISOString(),
            'email_verified_at' => $this->email_verified_at?->toISOString(),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            
            // Relationships
            'teams' => $this->whenLoaded('teams'),
            'events' => $this->whenLoaded('events'),
            'added_by' => new UserResource($this->whenLoaded('addedBy')),
            'added_users' => UserResource::collection($this->whenLoaded('addedUsers')),
            
            // Counts
            'teams_count' => $this->whenCounted('teams'),
            'events_count' => $this->whenCounted('events'),
        ];
    }
}