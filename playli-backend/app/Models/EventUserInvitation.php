<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventUserInvitation extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'invited_user_id',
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

    public function invitedUser()
    {
        return $this->belongsTo(User::class, 'invited_user_id');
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

    public function scopeByInvitedUser($query, $userId)
    {
        return $query->where('invited_user_id', $userId);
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

        // Create event participant
        $this->event->participants()->create([
            'user_id' => $this->invited_user_id,
            'rsvp' => 'accepted',
            'request_type' => 'private_invitation',
            'invited_by' => $this->invited_by,
            'applied_at' => now(),
            'responded_at' => now(),
        ]);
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
        return $this->invited_user_id === $userId && $this->is_pending;
    }

    public function canBeRejectedBy($userId)
    {
        return $this->invited_user_id === $userId && $this->is_pending;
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
        $summary = "Invitation to join '{$this->event->title}'";
        
        if ($this->has_message) {
            $summary .= " - " . $this->short_message;
        }
        
        return $summary;
    }

    public function isFromTeam()
    {
        return $this->event->team_id && $this->inviter->teamMemberships()
            ->where('team_id', $this->event->team_id)
            ->where('status', 'accepted')
            ->exists();
    }

    public function getInviterRole()
    {
        if ($this->isFromTeam()) {
            $teamMember = $this->inviter->teamMemberships()
                ->where('team_id', $this->event->team_id)
                ->first();
            
            if ($teamMember) {
                return $teamMember->role_in_team;
            }
        }
        
        return 'organizer';
    }
}
