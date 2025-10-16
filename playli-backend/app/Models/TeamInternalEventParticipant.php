<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamInternalEventParticipant extends Model
{
    use HasFactory;

    protected $fillable = [
        'team_internal_event_id',
        'user_id',
        'status',
        'response_note',
        'invited_at',
        'responded_at',
    ];

    protected $casts = [
        'invited_at' => 'datetime',
        'responded_at' => 'datetime',
    ];

    // Relationships
    public function teamInternalEvent()
    {
        return $this->belongsTo(TeamInternalEvent::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function team()
    {
        return $this->teamInternalEvent->team;
    }

    // Scopes
    public function scopeByEvent($query, $eventId)
    {
        return $query->where('team_internal_event_id', $eventId);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeInvited($query)
    {
        return $query->where('status', 'invited');
    }

    public function scopeAccepted($query)
    {
        return $query->where('status', 'accepted');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeMaybe($query)
    {
        return $query->where('status', 'maybe');
    }

    public function scopeResponded($query)
    {
        return $query->whereIn('status', ['accepted', 'rejected', 'maybe']);
    }

    public function scopeUnresponded($query)
    {
        return $query->where('status', 'invited');
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('invited_at', '>=', now()->subDays($days));
    }

    // Accessors
    public function getStatusAttribute()
    {
        return $this->attributes['status'];
    }

    public function getIsInvitedAttribute()
    {
        return $this->status === 'invited';
    }

    public function getIsAcceptedAttribute()
    {
        return $this->status === 'accepted';
    }

    public function getIsRejectedAttribute()
    {
        return $this->status === 'rejected';
    }

    public function getIsMaybeAttribute()
    {
        return $this->status === 'maybe';
    }

    public function getStatusLabelAttribute()
    {
        return ucfirst($this->status);
    }

    public function getHasResponseNoteAttribute()
    {
        return !empty(trim($this->response_note));
    }

    public function getShortResponseNoteAttribute()
    {
        if (!$this->has_response_note) {
            return null;
        }
        
        $note = strip_tags($this->response_note);
        if (strlen($note) > 100) {
            return substr($note, 0, 100) . '...';
        }
        return $note;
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

    public function getIsConfirmedAttribute()
    {
        return $this->is_accepted || $this->is_maybe;
    }

    public function getIsDeclinedAttribute()
    {
        return $this->is_rejected;
    }

    public function getParticipationStatusAttribute()
    {
        if ($this->is_accepted) {
            return 'confirmed';
        } elseif ($this->is_maybe) {
            return 'tentative';
        } elseif ($this->is_rejected) {
            return 'declined';
        } else {
            return 'pending';
        }
    }

    // Methods
    public function accept($note = null)
    {
        $this->update([
            'status' => 'accepted',
            'response_note' => $note,
            'responded_at' => now(),
        ]);
    }

    public function reject($note = null)
    {
        $this->update([
            'status' => 'rejected',
            'response_note' => $note,
            'responded_at' => now(),
        ]);
    }

    public function maybe($note = null)
    {
        $this->update([
            'status' => 'maybe',
            'response_note' => $note,
            'responded_at' => now(),
        ]);
    }

    public function resend()
    {
        $this->update([
            'invited_at' => now(),
            'status' => 'invited',
            'responded_at' => null,
            'response_note' => null,
        ]);
    }

    public function canBeResent()
    {
        return $this->is_rejected || $this->is_expired;
    }

    public function canBeCancelled()
    {
        return $this->is_invited;
    }

    public function canBeAcceptedBy($userId)
    {
        return $this->user_id === $userId && $this->is_invited;
    }

    public function canBeRejectedBy($userId)
    {
        return $this->user_id === $userId && $this->is_invited;
    }

    public function canBeMaybeBy($userId)
    {
        return $this->user_id === $userId && $this->is_invited;
    }

    public function canBeResentBy($userId)
    {
        return $this->teamInternalEvent->canBeEditedBy($userId) && $this->canBeResent();
    }

    public function canBeCancelledBy($userId)
    {
        return $this->teamInternalEvent->canBeEditedBy($userId) && $this->canBeCancelled();
    }

    public function getParticipationSummary()
    {
        $summary = "{$this->user->name} - {$this->status_label}";
        
        if ($this->has_response_note) {
            $summary .= " - " . $this->short_response_note;
        }
        
        return $summary;
    }

    public function getEventDetails()
    {
        return [
            'event_title' => $this->teamInternalEvent->title,
            'event_date' => $this->teamInternalEvent->event_date,
            'event_time' => $this->teamInternalEvent->event_time,
            'event_location' => $this->teamInternalEvent->location,
            'team_name' => $this->teamInternalEvent->team->name,
        ];
    }

    public function isFromTeamManager()
    {
        $teamMember = $this->user->teamMemberships()
            ->where('team_id', $this->teamInternalEvent->team_id)
            ->first();
        
        return $teamMember && in_array($teamMember->role_in_team, ['owner', 'manager']);
    }

    public function getTeamRole()
    {
        $teamMember = $this->user->teamMemberships()
            ->where('team_id', $this->teamInternalEvent->team_id)
            ->first();
        
        return $teamMember ? $teamMember->role_in_team : null;
    }

    public function getTeamRoleLabel()
    {
        $role = $this->getTeamRole();
        return $role ? ucfirst(str_replace('_', ' ', $role)) : 'Member';
    }

    public function getInvitationSummary()
    {
        $event = $this->teamInternalEvent;
        $team = $event->team;
        
        return "Invitation to join '{$event->title}' for team '{$team->name}'";
    }
}
