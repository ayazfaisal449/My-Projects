<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'sport_type_id',
        'organizer_id',
        'visibility',
        'description',
        'location',
        'city',
        'country',
        'state',
        'zipcode',
        'age_range',
        'gender',
        'team_id',
        'member_invitation',
        'timezone',
        'starts_at',
        'ends_at',
        'event_time',
        'max_participants',
        'status',
        'requires_approval',
        'price',
        'currency',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'event_time' => 'datetime',
        'member_invitation' => 'boolean',
        'requires_approval' => 'boolean',
        'price' => 'decimal:2',
    ];

    // Relationships
    public function sportType()
    {
        return $this->belongsTo(SportType::class);
    }

    public function organizer()
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function participants()
    {
        return $this->hasMany(EventParticipant::class);
    }

    public function acceptedParticipants()
    {
        return $this->hasMany(EventParticipant::class)->where('rsvp', 'accepted');
    }

    public function pendingParticipants()
    {
        return $this->hasMany(EventParticipant::class)->where('rsvp', 'pending');
    }

    public function userInvitations()
    {
        return $this->hasMany(EventUserInvitation::class);
    }

    public function teamInvitations()
    {
        return $this->hasMany(EventTeamInvitation::class);
    }

    public function boosts()
    {
        return $this->hasMany(EventBoost::class);
    }

    public function activeBoosts()
    {
        return $this->hasMany(EventBoost::class)->where('status', 'active');
    }

    public function ratings()
    {
        return $this->hasMany(EventRating::class);
    }

    public function conversation()
    {
        return $this->morphOne(Conversation::class, 'conversable');
    }

    public function matches()
    {
        return $this->hasMany(TeamMatch::class);
    }

    // Scopes
    public function scopePublic($query)
    {
        return $query->where('visibility', 'public');
    }

    public function scopePrivate($query)
    {
        return $query->where('visibility', 'private');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('starts_at', '>', now());
    }

    public function scopePast($query)
    {
        return $query->where('starts_at', '<', now());
    }

    public function scopeBoosted($query)
    {
        return $query->whereHas('boosts', function ($q) {
            $q->where('status', 'active');
        });
    }

    public function scopeBySportType($query, $sportTypeId)
    {
        return $query->where('sport_type_id', $sportTypeId);
    }

    public function scopeByOrganizer($query, $organizerId)
    {
        return $query->where('organizer_id', $organizerId);
    }

    public function scopeByTeam($query, $teamId)
    {
        return $query->where('team_id', $teamId);
    }

    public function scopeRequiresApproval($query)
    {
        return $query->where('requires_approval', true);
    }

    public function scopeFree($query)
    {
        return $query->where('price', 0);
    }

    public function scopePaid($query)
    {
        return $query->where('price', '>', 0);
    }

    // Accessors
    public function getIsPublicAttribute()
    {
        return $this->visibility === 'public';
    }

    public function getIsPrivateAttribute()
    {
        return $this->visibility === 'private';
    }

    public function getIsUpcomingAttribute()
    {
        return $this->starts_at->isFuture();
    }

    public function getIsPastAttribute()
    {
        return $this->starts_at->isPast();
    }

    public function getIsBoostedAttribute()
    {
        return $this->boosts()->where('status', 'active')->exists();
    }

    public function getParticipantCountAttribute()
    {
        return $this->acceptedParticipants()->count();
    }

    public function getIsFullAttribute()
    {
        if (!$this->max_participants) {
            return false;
        }
        return $this->participant_count >= $this->max_participants;
    }

    public function getLocationFullAttribute()
    {
        $parts = array_filter([$this->location, $this->city, $this->state, $this->country]);
        return implode(', ', $parts);
    }
}
