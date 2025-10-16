<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'title',
        'conversable_id',
        'conversable_type',
        'created_by',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relationships
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function conversable()
    {
        return $this->morphTo();
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function participants()
    {
        return $this->belongsToMany(User::class, 'conversation_participants')
                    ->withPivot('joined_at', 'left_at', 'is_admin')
                    ->withTimestamps();
    }

    public function lastMessage()
    {
        return $this->hasOne(Message::class)->latest();
    }

    public function unreadMessages()
    {
        return $this->hasMany(Message::class)->whereDoesntHave('reads');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->whereHas('participants', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        });
    }

    public function scopeEvent($query)
    {
        return $query->where('type', 'event');
    }

    public function scopeTeam($query)
    {
        return $query->where('type', 'team');
    }

    public function scopeIndividual($query)
    {
        return $query->where('type', 'individual');
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('updated_at', '>=', now()->subDays($days));
    }

    // Accessors
    public function getIsActiveAttribute()
    {
        return $this->attributes['is_active'];
    }

    public function getTypeLabelAttribute()
    {
        return ucfirst($this->type);
    }

    public function getParticipantCountAttribute()
    {
        return $this->participants()->count();
    }

    public function getLastMessageTimeAttribute()
    {
        $lastMessage = $this->lastMessage;
        return $lastMessage ? $lastMessage->created_at : $this->created_at;
    }

    public function getUnreadCountAttribute()
    {
        return $this->unreadMessages()->count();
    }

    public function getDisplayTitleAttribute()
    {
        if ($this->title) {
            return $this->title;
        }

        switch ($this->type) {
            case 'event':
                return $this->conversable ? $this->conversable->title : 'Event Chat';
            case 'team':
                return $this->conversable ? $this->conversable->name . ' Team Chat' : 'Team Chat';
            case 'individual':
                return 'Direct Message';
            default:
                return 'Chat';
        }
    }

    // Methods
    public function addParticipant($userId, $isAdmin = false)
    {
        $this->participants()->attach($userId, [
            'joined_at' => now(),
            'is_admin' => $isAdmin
        ]);
    }

    public function removeParticipant($userId)
    {
        $this->participants()->updateExistingPivot($userId, [
            'left_at' => now()
        ]);
    }

    public function isParticipant($userId)
    {
        return $this->participants()->where('user_id', $userId)->exists();
    }

    public function isAdmin($userId)
    {
        $participant = $this->participants()->where('user_id', $userId)->first();
        return $participant ? $participant->pivot->is_admin : false;
    }

    public function canSendMessage($userId)
    {
        return $this->isParticipant($userId) && $this->is_active;
    }

    public function markAsInactive()
    {
        $this->update(['is_active' => false]);
    }

    public function markAsActive()
    {
        $this->update(['is_active' => true]);
    }

    public function getConversationType()
    {
        return $this->type;
    }

    public function isEventChat()
    {
        return $this->type === 'event';
    }

    public function isTeamChat()
    {
        return $this->type === 'team';
    }

    public function isIndividualChat()
    {
        return $this->type === 'individual';
    }
}
