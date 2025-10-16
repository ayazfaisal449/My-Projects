<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventParticipant extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'user_id',
        'rsvp',
        'applied_at',
        'responded_at',
        'note',
        'request_type',
        'invited_by',
        'rejection_reason',
    ];

    protected $casts = [
        'applied_at' => 'datetime',
        'responded_at' => 'datetime',
    ];

    // Relationships
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function inviter()
    {
        return $this->belongsTo(User::class, 'invited_by');
    }

    // Scopes
    public function scopeAccepted($query)
    {
        return $query->where('rsvp', 'accepted');
    }

    public function scopePending($query)
    {
        return $query->where('rsvp', 'pending');
    }

    public function scopeRejected($query)
    {
        return $query->where('rsvp', 'rejected');
    }

    public function scopeCancelled($query)
    {
        return $query->where('rsvp', 'cancelled');
    }

    public function scopeCheckedIn($query)
    {
        return $query->where('rsvp', 'checked_in');
    }

    public function scopePublicJoin($query)
    {
        return $query->where('request_type', 'public_join');
    }

    public function scopePrivateInvitation($query)
    {
        return $query->where('request_type', 'private_invitation');
    }

    public function scopeTeamInvitation($query)
    {
        return $query->where('request_type', 'team_invitation');
    }

    // Accessors
    public function getIsAcceptedAttribute()
    {
        return $this->rsvp === 'accepted';
    }

    public function getIsPendingAttribute()
    {
        return $this->rsvp === 'pending';
    }

    public function getIsRejectedAttribute()
    {
        return $this->rsvp === 'rejected';
    }

    public function getIsCancelledAttribute()
    {
        return $this->rsvp === 'cancelled';
    }

    public function getIsCheckedInAttribute()
    {
        return $this->rsvp === 'checked_in';
    }

    public function getIsPublicJoinAttribute()
    {
        return $this->request_type === 'public_join';
    }

    public function getIsPrivateInvitationAttribute()
    {
        return $this->request_type === 'private_invitation';
    }

    public function getIsTeamInvitationAttribute()
    {
        return $this->request_type === 'team_invitation';
    }

    // Methods
    public function accept()
    {
        $this->update([
            'rsvp' => 'accepted',
            'responded_at' => now(),
        ]);
    }

    public function reject($reason = null)
    {
        $this->update([
            'rsvp' => 'rejected',
            'responded_at' => now(),
            'rejection_reason' => $reason,
        ]);
    }

    public function cancel()
    {
        $this->update([
            'rsvp' => 'cancelled',
            'responded_at' => now(),
        ]);
    }

    public function checkIn()
    {
        $this->update([
            'rsvp' => 'checked_in',
            'responded_at' => now(),
        ]);
    }

    public function isInvited()
    {
        return in_array($this->request_type, ['private_invitation', 'team_invitation']);
    }

    public function isPublicJoin()
    {
        return $this->request_type === 'public_join';
    }

    public function canBeCancelled()
    {
        return in_array($this->rsvp, ['accepted', 'pending']);
    }

    public function canBeCheckedIn()
    {
        return $this->rsvp === 'accepted';
    }
}
