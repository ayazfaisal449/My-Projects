<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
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
            'title' => $this->title,
            'description' => $this->description,
            'visibility' => $this->visibility,
            'status' => $this->status,
            'location' => $this->location,
            'location_full' => $this->location_full,
            'city' => $this->city,
            'state' => $this->state,
            'country' => $this->country,
            'zipcode' => $this->zipcode,
            'age_range' => $this->age_range,
            'gender' => $this->gender,
            'timezone' => $this->timezone,
            'starts_at' => $this->starts_at?->toISOString(),
            'ends_at' => $this->ends_at?->toISOString(),
            'event_time' => $this->event_time?->toISOString(),
            'max_participants' => $this->max_participants,
            'participant_count' => $this->participant_count,
            'is_full' => $this->is_full,
            'requires_approval' => $this->requires_approval,
            'price' => $this->price,
            'currency' => $this->currency,
            'is_public' => $this->is_public,
            'is_private' => $this->is_private,
            'is_upcoming' => $this->is_upcoming,
            'is_past' => $this->is_past,
            'is_boosted' => $this->is_boosted,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),

            // Relationships
            'sport_type' => new SportTypeResource($this->whenLoaded('sportType')),
            'organizer' => new UserResource($this->whenLoaded('organizer')),
            'team' => new TeamResource($this->whenLoaded('team')),
            'participants' => EventParticipantResource::collection($this->whenLoaded('participants')),
            'accepted_participants' => EventParticipantResource::collection($this->whenLoaded('acceptedParticipants')),
            'pending_participants' => EventParticipantResource::collection($this->whenLoaded('pendingParticipants')),
            'boosts' => EventBoostResource::collection($this->whenLoaded('boosts')),
            'active_boosts' => EventBoostResource::collection($this->whenLoaded('activeBoosts')),
            'ratings' => EventRatingResource::collection($this->whenLoaded('ratings')),

            // User-specific data (when authenticated)
            'user_participation' => $this->when($request->user(), function () use ($request) {
                if ($request->user()) {
                    $participation = $this->participants()->where('user_id', $request->user()->id)->first();
                    return $participation ? new EventParticipantResource($participation) : null;
                }
                return null;
            }),

            'can_join' => $this->when($request->user(), function () use ($request) {
                if (!$request->user()) return false;
                
                // Check if user is already participating
                $isParticipating = $this->participants()->where('user_id', $request->user()->id)->exists();
                if ($isParticipating) return false;
                
                // Check if event is full
                if ($this->is_full) return false;
                
                // Check if event is past
                if ($this->is_past) return false;
                
                // Check if user meets age requirements
                if ($this->age_range && $request->user()->age) {
                    $ageRange = explode('-', $this->age_range);
                    if (count($ageRange) === 2) {
                        $minAge = (int)$ageRange[0];
                        $maxAge = (int)$ageRange[1];
                        if ($request->user()->age < $minAge || $request->user()->age > $maxAge) {
                            return false;
                        }
                    }
                }
                
                // Check if user meets gender requirements
                if ($this->gender && $this->gender !== 'any' && $request->user()->gender !== $this->gender) {
                    return false;
                }
                
                return true;
            }),

            'can_leave' => $this->when($request->user(), function () use ($request) {
                if (!$request->user()) return false;
                
                $participation = $this->participants()->where('user_id', $request->user()->id)->first();
                return $participation && $participation->rsvp === 'accepted';
            }),

            'can_edit' => $this->when($request->user(), function () use ($request) {
                if (!$request->user()) return false;
                return $this->organizer_id === $request->user()->id;
            }),

            'can_delete' => $this->when($request->user(), function () use ($request) {
                if (!$request->user()) return false;
                return $this->organizer_id === $request->user()->id || $request->user()->hasRole('admin');
            }),
        ];
    }
}