<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'sport_type_id',
        'age_min',
        'age_max',
        'total_users_required',
        'team_type',
        'home',
        'logo_path',
        'description',
        'upcoming_events',
        'created_by',
        'status',
    ];

    protected $casts = [
        'age_min' => 'integer',
        'age_max' => 'integer',
        'total_users_required' => 'integer',
        'upcoming_events' => 'array',
    ];

    // Relationships
    public function sportType()
    {
        return $this->belongsTo(SportType::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function members()
    {
        return $this->hasMany(TeamMember::class);
    }

    public function acceptedMembers()
    {
        return $this->hasMany(TeamMember::class)->where('status', 'accepted');
    }

    public function pendingMembers()
    {
        return $this->hasMany(TeamMember::class)->where('status', 'pending');
    }

    public function owners()
    {
        return $this->hasMany(TeamMember::class)->where('role_in_team', 'owner');
    }

    public function managers()
    {
        return $this->hasMany(TeamMember::class)->where('role_in_team', 'manager');
    }

    public function regularMembers()
    {
        return $this->hasMany(TeamMember::class)->where('role_in_team', 'member');
    }

    public function internalEvents()
    {
        return $this->hasMany(TeamInternalEvent::class);
    }

    public function upcomingInternalEvents()
    {
        return $this->hasMany(TeamInternalEvent::class)
                    ->where('event_date', '>', now())
                    ->where('status', 'scheduled');
    }

    public function matches()
    {
        return $this->hasMany(TeamMatch::class);
    }

    public function opponentMatches()
    {
        return $this->hasMany(TeamMatch::class, 'opponent_team_id');
    }

    public function events()
    {
        return $this->hasMany(Event::class);
    }

    public function eventInvitations()
    {
        return $this->hasMany(EventTeamInvitation::class);
    }

    public function conversation()
    {
        return $this->morphOne(Conversation::class, 'conversable');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopePublic($query)
    {
        return $query->where('team_type', 'public');
    }

    public function scopeSemiPublic($query)
    {
        return $query->where('team_type', 'semi_public');
    }

    public function scopeBySport($query, $sportTypeId)
    {
        return $query->where('sport_type_id', $sportTypeId);
    }

    public function scopeByAgeRange($query, $minAge, $maxAge = null)
    {
        if ($maxAge) {
            return $query->where('age_min', '<=', $maxAge)->where('age_max', '>=', $minAge);
        }
        return $query->where('age_min', '<=', $minAge)->where('age_max', '>=', $minAge);
    }

    public function scopeComplete($query)
    {
        return $query->whereRaw('(SELECT COUNT(*) FROM team_members WHERE team_members.team_id = teams.id AND team_members.status = "accepted") >= teams.total_users_required');
    }

    public function scopeIncomplete($query)
    {
        return $query->whereRaw('(SELECT COUNT(*) FROM team_members WHERE team_members.team_id = teams.id AND team_members.status = "accepted") < teams.total_users_required');
    }

    public function scopeByCreator($query, $creatorId)
    {
        return $query->where('created_by', $creatorId);
    }

    // Accessors
    public function getMemberCountAttribute()
    {
        return $this->acceptedMembers()->count();
    }

    public function getIsFullAttribute()
    {
        if (!$this->total_users_required) {
            return false;
        }
        return $this->member_count >= $this->total_users_required;
    }

    public function getIsCompleteAttribute()
    {
        return $this->is_full;
    }

    public function getIsIncompleteAttribute()
    {
        return !$this->is_full;
    }

    public function getLogoUrlAttribute()
    {
        if ($this->logo_path) {
            return url('storage/' . $this->logo_path);
        }
        return url('images/default-team-logo.png');
    }

    public function getAgeRangeAttribute()
    {
        if ($this->age_min && $this->age_max) {
            return "{$this->age_min}-{$this->age_max}";
        } elseif ($this->age_min) {
            return "{$this->age_min}+";
        } elseif ($this->age_max) {
            return "Up to {$this->age_max}";
        }
        return 'Any age';
    }

    // Methods
    public function hasMember($userId)
    {
        return $this->acceptedMembers()->where('user_id', $userId)->exists();
    }

    public function isOwner($userId)
    {
        return $this->owners()->where('user_id', $userId)->exists();
    }

    public function isManager($userId)
    {
        return $this->managers()->where('user_id', $userId)->exists();
    }

    public function canManage($userId)
    {
        return $this->isOwner($userId) || $this->isManager($userId);
    }

    public function canEdit($userId)
    {
        return $this->isOwner($userId);
    }
}
