<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar_path',
        'profile_picture',
        'phone',
        'bio',
        'location',
        'preferences',
        'sport_type_ids',
        'is_active',
        'signup_paid_at',
        'added_by',
        'age',
        'gender',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'signup_paid_at' => 'datetime',
        'is_active' => 'boolean',
        'age' => 'integer',
        'preferences' => 'array',
        'sport_type_ids' => 'array',
    ];

    // Specify which guard to use for roles and permissions
    protected $guard_name = 'api';

    // Self-referencing relationship (user added by another user)
    public function addedBy()
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    public function addedUsers()
    {
        return $this->hasMany(User::class, 'added_by');
    }

    // Events relationships
    public function organizedEvents()
    {
        return $this->hasMany(Event::class, 'organizer_id');
    }

    public function eventParticipations()
    {
        return $this->hasMany(EventParticipant::class);
    }

    public function eventInvitations()
    {
        return $this->hasMany(EventUserInvitation::class, 'invited_user_id');
    }

    public function sentEventInvitations()
    {
        return $this->hasMany(EventUserInvitation::class, 'invited_by');
    }

    // Teams relationships
    public function teamMemberships()
    {
        return $this->hasMany(TeamMember::class);
    }

    public function ownedTeams()
    {
        return $this->hasMany(Team::class, 'created_by');
    }

    public function teamInvitations()
    {
        return $this->hasMany(TeamMember::class, 'invited_user_id');
    }

    public function sentTeamInvitations()
    {
        return $this->hasMany(TeamMember::class, 'invited_by');
    }

    // Internal team events
    public function internalEventParticipations()
    {
        return $this->hasMany(TeamInternalEventParticipant::class);
    }

    public function createdInternalEvents()
    {
        return $this->hasMany(TeamInternalEvent::class, 'created_by');
    }

    // Matches
    public function createdMatches()
    {
        return $this->hasMany(TeamMatch::class, 'created_by');
    }

    // Chat relationships
    public function conversations()
    {
        return $this->hasMany(Conversation::class, 'created_by');
    }

    public function messages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    // Reports
    public function submittedReports()
    {
        return $this->hasMany(Report::class, 'reporter_id');
    }

    public function resolvedReports()
    {
        return $this->hasMany(Report::class, 'resolved_by');
    }

    // Ratings
    public function givenRatings()
    {
        return $this->hasMany(EventRating::class, 'rater_id');
    }

    public function receivedRatings()
    {
        return $this->hasMany(EventRating::class, 'rated_user_id');
    }

    // Get user's sport types based on stored IDs
    public function getSportTypes()
    {
        if (empty($this->sport_type_ids)) {
            return collect();
        }
        
        return SportType::whereIn('id', $this->sport_type_ids)->get();
    }

    // Payments
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function paymentMethods()
    {
        return $this->hasMany(PaymentMethod::class);
    }

    // Boost subscriptions
    public function boostSubscriptions()
    {
        return $this->hasMany(BoostSubscription::class);
    }

    public function eventBoosts()
    {
        return $this->hasMany(EventBoost::class);
    }

    // Sport types created by user
    public function createdSportTypes()
    {
        return $this->hasMany(SportType::class, 'created_by');
    }

    // Boost plans created by user (admin)
    public function createdBoostPlans()
    {
        return $this->hasMany(BoostPlan::class, 'created_by');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopePaid($query)
    {
        return $query->whereNotNull('signup_paid_at');
    }

    // Accessors
    public function getIsPaidAttribute()
    {
        return !is_null($this->signup_paid_at);
    }

    public function getAvatarUrlAttribute()
    {
        if ($this->avatar_path) {
            return url('storage/' . $this->avatar_path);
        }
        return url('images/default-avatar.png');
    }

    public function getProfilePictureUrlAttribute()
    {
        if ($this->profile_picture) {
            return url('storage/' . $this->profile_picture);
        }
        return null;
    }

    // Additional relationships for profile
    public function events()
    {
        return $this->organizedEvents();
    }

    public function teams()
    {
        return $this->ownedTeams();
    }
}
