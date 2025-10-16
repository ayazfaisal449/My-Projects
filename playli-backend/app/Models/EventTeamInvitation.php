<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventTeamInvitation extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'team_id',
        'invited_by',
        'status',
        'message',
        'invited_at',
        'responded_at',
    ];

    protected $casts = [
        'invited_at' => 'datetime',
        'responded_at' => 'datetime',
    ];

    // Relationships
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function inviter()
    {
        return $this->belongsTo(User::class, 'invited_by');
    }

    // Scopes
    public function scopeByEvent($query, $eventId)
    {
        return $query->where('event_id', $eventId);
    }

    public function scopeByTeam($query, $teamId)
    {
        return $query->where('team_id', $teamId);
    }

    public function scopeByInviter($query, $inviterId)
    {
        return $query->where('invited_by', $inviterId);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeAccepted($query)
    {
        return $query->where('status', 'accepted');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('invited_at', '>=', now()->subDays($days));
    }

    public function scopeUnresponded($query)
    {
        return $query->where('status', 'pending');
    }

    // Accessors
    public function getStatusAttribute()
    {
        return $this->attributes['status'];
    }

    public function getIsPendingAttribute()
    {
        return $this->status === 'pending';
    }

    public function getIsAcceptedAttribute()
    {
        return $this->status === 'accepted';
    }

    public function getIsRejectedAttribute()
    {
        return $this->status === 'rejected';
    }

    public function getStatusLabelAttribute()
    {
        return ucfirst($this->status);
    }

    public function getHasMessageAttribute()
    {
        return !empty(trim($this->message));
    }

    public function getShortMessageAttribute()
    {
        if (!$this->has_message) {
            return null;
        }
        
        $message = strip_tags($this->message);
        if (strlen($message) > 100) {
            return substr($message, 0, 100) . '...';
        }
        return $message;
    }

    public function getDaysSinceInvitedAttribute()
    {
        return $this->invited_at->diffInDays(now());
    }

    public function getDaysSinceResponseAttribute()
    {
        if (!$this->responded_at) {
            return null;
        }
        return $this->responded_at->diffInDays(now());
    }

    public function getIsExpiredAttribute()
    {
        // Consider invitation expired after 7 days
        return $this->days_since_invited > 7;
    }

    public function getResponseTimeAttribute()
    {
        if (!$this->responded_at) {
            return null;
        }
        return $this->invited_at->diffInHours($this->responded_at);
    }

    // Methods
    public function accept()
    {
        $this->update([
            'status' => 'accepted',
            'responded_at' => now(),
        ]);

        // Add all team members as event participants
        $teamMembers = $this->team->acceptedMembers;
        
        foreach ($teamMembers as $member) {
            $this->event->participants()->create([
                'user_id' => $member->user_id,
                'rsvp' => 'accepted',
                'request_type' => 'team_invitation',
                'invited_by' => $this->invited_by,
                'applied_at' => now(),
                'responded_at' => now(),
            ]);
        }
    }

    public function reject($reason = null)
    {
        $this->update([
            'status' => 'rejected',
            'responded_at' => now(),
        ]);
    }

    public function resend()
    {
        $this->update([
            'invited_at' => now(),
            'status' => 'pending',
            'responded_at' => null,
        ]);
    }

    public function canBeResent()
    {
        return $this->is_rejected || $this->is_expired;
    }

    public function canBeCancelled()
    {
        return $this->is_pending;
    }

    public function canBeAcceptedBy($userId)
    {
        return $this->team->canManage($userId) && $this->is_pending;
    }

    public function canBeRejectedBy($userId)
    {
        return $this->team->canManage($userId) && $this->is_pending;
    }

    public function canBeResentBy($userId)
    {
        return $this->invited_by === $userId && $this->canBeResent();
    }

    public function canBeCancelledBy($userId)
    {
        return $this->invited_by === $userId && $this->canBeCancelled();
    }

    public function getInvitationSummary()
    {
        $summary = "Team '{$this->team->name}' invited to join '{$this->event->title}'";
        
        if ($this->has_message) {
            $summary .= " - " . $this->short_message;
        }
        
        return $summary;
    }

    public function getTeamMemberCount()
    {
        return $this->team->acceptedMembers()->count();
    }

    public function isFromEventOrganizer()
    {
        return $this->event->organizer_id === $this->invited_by;
    }

    public function isFromTeamMember()
    {
        return $this->team->hasMember($this->invited_by);
    }

    public function getInviterRole()
    {
        if ($this->isFromEventOrganizer()) {
            return 'event_organizer';
        }
        
        if ($this->isFromTeamMember()) {
            $teamMember = $this->team->members()->where('user_id', $this->invited_by)->first();
            return $teamMember ? $teamMember->role_in_team : 'team_member';
        }
        
        return 'unknown';
    }

    public function getExpectedParticipants()
    {
        if ($this->is_accepted) {
            return $this->team->acceptedMembers()->count();
        }
        
        return 0;
    }

    public function getTeamAvailability()
    {
        if (!$this->is_accepted) {
            return 'pending_response';
        }
        
        $teamMembers = $this->team->acceptedMembers()->count();
        $eventCapacity = $this->event->max_participants;
        
        if (!$eventCapacity) {
            return 'unlimited';
        }
        
        if ($teamMembers <= $eventCapacity) {
            return 'available';
        }
        
        return 'over_capacity';
    }
}
