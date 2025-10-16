<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SportTypeResource extends JsonResource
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
            'slug' => $this->slug,
            'source' => $this->source,
            'is_active' => $this->is_active,
            'icon' => $this->icon,
            'icon_url' => $this->icon_url,
            'description' => $this->description,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            
            // Relationships
            'creator' => new UserResource($this->whenLoaded('creator')),
            
            // Counts
            'events_count' => $this->whenCounted('events'),
            'teams_count' => $this->whenCounted('teams'),
            'users_count' => $this->whenCounted('users'),
            
            // Pivot data for user_sport_types
            'pivot' => $this->when($this->pivot, [
                'source' => $this->pivot?->source,
                'is_active' => $this->pivot?->is_active,
                'created_at' => $this->pivot?->created_at?->toISOString(),
                'updated_at' => $this->pivot?->updated_at?->toISOString(),
            ]),
        ];
    }
}
