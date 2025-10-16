<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamInternalEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'team_id',
        'title',
        'description',
        'location',
        'event_date',
        'event_time',
        'max_participants',
        'status',
        'created_by',
    ];

    protected $casts = [
        'event_date' => 'date',
        'event_time' => 'string',
        'max_participants' => 'integer',
    ];

    // Relationships
    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function participants()
    {
        return $this->hasMany(TeamInternalEventParticipant::class);
    }

    public function acceptedParticipants()
    {
        return $this->hasMany(TeamInternalEventParticipant::class)->where('status', 'accepted');
    }

    public function pendingParticipants()
    {
        return $this->hasMany(TeamInternalEventParticipant::class)->where('status', 'invited');
    }

    public function rejectedParticipants()
    {
        return $this->hasMany(TeamInternalEventParticipant::class)->where('status', 'rejected');
    }

    public function maybeParticipants()
    {
        return $this->hasMany(TeamInternalEventParticipant::class)->where('status', 'maybe');
    }

    // Scopes
    public function scopeByTeam($query, $teamId)
    {
        return $query->where('team_id', $teamId);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeScheduled($query)
    {
        return $query->where('status', 'scheduled');
    }

    public function scopeOngoing($query)
    {
        return $query->where('status', 'ongoing');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    public function scopeByDate($query, $date)
    {
        return $query->whereDate('event_date', $date);
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('event_date', [$startDate, $endDate]);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('event_date', '>', now())
                    ->where('status', 'scheduled');
    }

    public function scopePast($query)
    {
        return $query->where('event_date', '<', now());
    }

    public function scopeToday($query)
    {
        return $query->whereDate('event_date', today());
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('event_date', [now()->startOfWeek(), now()->endOfWeek()]);
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('event_date', now()->month)
                    ->whereYear('event_date', now()->year);
    }

    public function scopeByCreator($query, $creatorId)
    {
        return $query->where('created_by', $creatorId);
    }

    // Accessors
    public function getStatusAttribute()
    {
        return $this->attributes['status'];
    }

    public function getIsScheduledAttribute()
    {
        return $this->status === 'scheduled';
    }

    public function getIsOngoingAttribute()
    {
        return $this->status === 'ongoing';
    }

    public function getIsCompletedAttribute()
    {
        return $this->status === 'completed';
    }

    public function getIsCancelledAttribute()
    {
        return $this->status === 'cancelled';
    }

    public function getStatusLabelAttribute()
    {
        return ucfirst($this->status);
    }

    public function getEventDateTimeAttribute()
    {
        if ($this->event_time) {
            // Parse time string (e.g., "18:00") and set it on the date
            $time = \Carbon\Carbon::createFromFormat('H:i', $this->event_time);
            return $this->event_date->setTime($time->hour, $time->minute);
        }
        return $this->event_date;
    }

    public function getIsUpcomingAttribute()
    {
        return $this->event_date->isFuture() && $this->is_scheduled;
    }

    public function getIsPastAttribute()
    {
        return $this->event_date->isPast();
    }

    public function getIsTodayAttribute()
    {
        return $this->event_date->isToday();
    }

    public function getDaysUntilEventAttribute()
    {
        if ($this->is_upcoming) {
            return now()->diffInDays($this->event_date, false);
        }
        return null;
    }

    public function getDaysSinceEventAttribute()
    {
        if ($this->is_past) {
            return $this->event_date->diffInDays(now());
        }
        return null;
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

    public function getAvailableSpotsAttribute()
    {
        if (!$this->max_participants) {
            return null;
        }
        return max(0, $this->max_participants - $this->participant_count);
    }

    public function getLocationFullAttribute()
    {
        return $this->location ?: 'TBD';
    }

    public function getShortDescriptionAttribute()
    {
        if (!$this->description) {
            return null;
        }
        
        $description = strip_tags($this->description);
        if (strlen($description) > 100) {
            return substr($description, 0, 100) . '...';
        }
        return $description;
    }

    // Methods
    public function startEvent()
    {
        $this->update(['status' => 'ongoing']);
    }

    public function completeEvent()
    {
        $this->update(['status' => 'completed']);
    }

    public function cancelEvent()
    {
        $this->update(['status' => 'cancelled']);
    }

    public function rescheduleEvent($newDate, $newTime = null)
    {
        $this->update([
            'event_date' => $newDate,
            'event_time' => $newTime ?? $this->event_time,
            'status' => 'scheduled',
        ]);
    }

    public function canBeEditedBy($userId)
    {
        return $this->created_by === $userId || $this->team->canEdit($userId);
    }

    public function canBeCancelledBy($userId)
    {
        return $this->canBeEditedBy($userId) && $this->is_scheduled;
    }

    public function canBeStartedBy($userId)
    {
        return $this->canBeEditedBy($userId) && $this->is_scheduled;
    }

    public function canBeCompletedBy($userId)
    {
        return $this->canBeEditedBy($userId) && $this->is_ongoing;
    }

    public function inviteParticipant($userId, $message = null)
    {
        return $this->participants()->create([
            'user_id' => $userId,
            'status' => 'invited',
            'invited_at' => now(),
        ]);
    }

    public function removeParticipant($userId)
    {
        $this->participants()->where('user_id', $userId)->delete();
    }

    public function isParticipant($userId)
    {
        return $this->participants()->where('user_id', $userId)->exists();
    }

    public function getParticipantStatus($userId)
    {
        $participant = $this->participants()->where('user_id', $userId)->first();
        return $participant ? $participant->status : null;
    }

    public function getEventSummary()
    {
        $summary = $this->title;
        
        if ($this->event_date) {
            $summary .= " on " . $this->event_date->format('M j, Y');
        }
        
        if ($this->event_time) {
            // Convert 24-hour format to 12-hour format
            $time = \Carbon\Carbon::createFromFormat('H:i', $this->event_time);
            $summary .= " at " . $time->format('g:i A');
        }
        
        if ($this->location) {
            $summary .= " at " . $this->location;
        }
        
        return $summary;
    }
}
