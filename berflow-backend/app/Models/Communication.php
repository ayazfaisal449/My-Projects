<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Communication extends Model
{
     use SoftDeletes, HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'read_at' => 'datetime',
        'sent_at' => 'datetime',
        'metadata' => 'array'
    ];

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function conversation()
    {
        return $this->belongsTo(Conversation::class);
    }

    public function attachments()
    {
        return $this->hasMany(CommunicationAttachment::class);
    }
    // Scope to filter unread messages
    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }

    // Scope to get messages between two users
    public function scopeBetweenUsers($query, $user1, $user2)
    {
        return $query->where(function ($q) use ($user1, $user2) {
            $q->where([
                ['sender_id', $user1->id],
                ['sender_type', $user1->type],
                ['receiver_id', $user2->id],
                ['receiver_type', $user2->type],
            ])->orWhere([
                ['sender_id', $user2->id],
                ['sender_type', $user2->type],
                ['receiver_id', $user1->id],
                ['receiver_type', $user1->type],
            ]);
        });
    }
}
