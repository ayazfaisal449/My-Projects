<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventRating extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'rater_id',
        'rated_user_id',
        'rating',
        'feedback',
        'rating_type',
        'is_anonymous',
        'is_verified_participant',
    ];

    protected $casts = [
        'rating' => 'integer',
        'is_anonymous' => 'boolean',
        'is_verified_participant' => 'boolean',
    ];

    protected $hidden = [
        'is_anonymous',
    ];

    // Relationships
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function rater()
    {
        return $this->belongsTo(User::class, 'rater_id');
    }

    public function ratedUser()
    {
        return $this->belongsTo(User::class, 'rated_user_id');
    }

    // Scopes
    public function scopeByEvent($query, $eventId)
    {
        return $query->where('event_id', $eventId);
    }

    public function scopeByRater($query, $raterId)
    {
        return $query->where('rater_id', $raterId);
    }

    public function scopeByRatedUser($query, $ratedUserId)
    {
        return $query->where('rated_user_id', $ratedUserId);
    }

    public function scopeByRating($query, $rating)
    {
        return $query->where('rating', $rating);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('rating_type', $type);
    }

    public function scopeHighRating($query, $minRating = 4)
    {
        return $query->where('rating', '>=', $minRating);
    }

    public function scopeLowRating($query, $maxRating = 2)
    {
        return $query->where('rating', '<=', $maxRating);
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified_participant', true);
    }

    public function scopeAnonymous($query)
    {
        return $query->where('is_anonymous', true);
    }

    public function scopePublic($query)
    {
        return $query->where('is_anonymous', false);
    }

    public function scopeRecent($query, $days = 90)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    // Accessors
    public function getRatingAttribute()
    {
        return $this->attributes['rating'];
    }

    public function getIsAnonymousAttribute()
    {
        return $this->attributes['is_anonymous'];
    }

    public function getIsVerifiedParticipantAttribute()
    {
        return $this->attributes['is_verified_participant'];
    }

    public function getRatingLabelAttribute()
    {
        switch ($this->rating) {
            case 5: return 'Excellent';
            case 4: return 'Very Good';
            case 3: return 'Good';
            case 2: return 'Fair';
            case 1: return 'Poor';
            default: return 'Unknown';
        }
    }

    public function getRatingStarsAttribute()
    {
        return str_repeat('★', $this->rating) . str_repeat('☆', 5 - $this->rating);
    }

    public function getTypeLabelAttribute()
    {
        return ucfirst(str_replace('_', ' ', $this->rating_type));
    }

    public function getRaterDisplayNameAttribute()
    {
        if ($this->is_anonymous) {
            return 'Anonymous User';
        }
        return $this->rater->name ?? 'Unknown User';
    }

    public function getHasFeedbackAttribute()
    {
        return !empty(trim($this->feedback));
    }

    public function getShortFeedbackAttribute()
    {
        if (!$this->has_feedback) {
            return null;
        }
        
        $feedback = strip_tags($this->feedback);
        if (strlen($feedback) > 100) {
            return substr($feedback, 0, 100) . '...';
        }
        return $feedback;
    }

    public function getIsHighRatingAttribute()
    {
        return $this->rating >= 4;
    }

    public function getIsLowRatingAttribute()
    {
        return $this->rating <= 2;
    }

    public function getIsMediumRatingAttribute()
    {
        return $this->rating === 3;
    }

    // Methods
    public function canBeEditedBy($userId)
    {
        return $this->rater_id === $userId && $this->created_at->diffInHours(now()) <= 24;
    }

    public function canBeDeletedBy($userId)
    {
        return $this->rater_id === $userId || $this->event->organizer_id === $userId;
    }

    public function isPositiveRating()
    {
        return $this->rating >= 4;
    }

    public function isNegativeRating()
    {
        return $this->rating <= 2;
    }

    public function isNeutralRating()
    {
        return $this->rating === 3;
    }

    public function getRatingImpact()
    {
        if ($this->is_positive_rating) {
            return 'positive';
        } elseif ($this->is_negative_rating) {
            return 'negative';
        }
        return 'neutral';
    }

    public function updateRating($newRating, $newFeedback = null)
    {
        $this->update([
            'rating' => $newRating,
            'feedback' => $newFeedback ?? $this->feedback,
        ]);
    }

    public function makeAnonymous()
    {
        $this->update(['is_anonymous' => true]);
    }

    public function makePublic()
    {
        $this->update(['is_anonymous' => false]);
    }

    public function verifyParticipation()
    {
        $this->update(['is_verified_participant' => true]);
    }

    public function unverifyParticipation()
    {
        $this->update(['is_verified_participant' => false]);
    }
}
