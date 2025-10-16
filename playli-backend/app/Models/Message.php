<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'conversation_id',
        'sender_id',
        'content',
        'type',
        'metadata',
        'is_edited',
        'edited_at',
    ];

    protected $casts = [
        'is_edited' => 'boolean',
        'edited_at' => 'datetime',
        'metadata' => 'array',
    ];

    protected $hidden = [
        'metadata',
    ];

    // Relationships
    public function conversation()
    {
        return $this->belongsTo(Conversation::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function attachments()
    {
        return $this->hasMany(MessageAttachment::class);
    }

    public function reads()
    {
        return $this->hasMany(MessageRead::class);
    }

    public function readBy()
    {
        return $this->belongsToMany(User::class, 'message_reads')
                    ->withPivot('read_at')
                    ->withTimestamps();
    }

    // Scopes
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeText($query)
    {
        return $query->where('type', 'text');
    }

    public function scopeImage($query)
    {
        return $query->where('type', 'image');
    }

    public function scopeFile($query)
    {
        return $query->where('type', 'file');
    }

    public function scopeBySender($query, $senderId)
    {
        return $query->where('sender_id', $senderId);
    }

    public function scopeByConversation($query, $conversationId)
    {
        return $query->where('conversation_id', $conversationId);
    }

    public function scopeUnread($query, $userId)
    {
        return $query->whereDoesntHave('reads', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        });
    }

    public function scopeRead($query, $userId)
    {
        return $query->whereHas('reads', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        });
    }

    public function scopeRecent($query, $limit = 50)
    {
        return $query->latest()->limit($limit);
    }

    // Accessors
    public function getIsEditedAttribute()
    {
        return $this->attributes['is_edited'];
    }

    public function getTypeLabelAttribute()
    {
        return ucfirst($this->type);
    }

    public function getIsTextAttribute()
    {
        return $this->type === 'text';
    }

    public function getIsImageAttribute()
    {
        return $this->type === 'image';
    }

    public function getIsFileAttribute()
    {
        return $this->type === 'file';
    }

    public function getHasAttachmentsAttribute()
    {
        return $this->attachments()->exists();
    }

    public function getAttachmentCountAttribute()
    {
        return $this->attachments()->count();
    }

    public function getReadCountAttribute()
    {
        return $this->reads()->count();
    }

    public function getUnreadCountAttribute()
    {
        return $this->conversation->participants()->count() - $this->read_count;
    }

    public function getFormattedContentAttribute()
    {
        if ($this->is_text) {
            return nl2br(e($this->content));
        }
        return $this->content;
    }

    public function getShortContentAttribute()
    {
        $content = strip_tags($this->content);
        if (strlen($content) > 100) {
            return substr($content, 0, 100) . '...';
        }
        return $content;
    }

    // Methods
    public function edit($newContent)
    {
        $this->update([
            'content' => $newContent,
            'is_edited' => true,
            'edited_at' => now(),
        ]);
    }

    public function markAsRead($userId)
    {
        $this->reads()->updateOrCreate(
            ['user_id' => $userId],
            ['read_at' => now()]
        );
    }

    public function isReadBy($userId)
    {
        return $this->reads()->where('user_id', $userId)->exists();
    }

    public function canBeEditedBy($userId)
    {
        return $this->sender_id === $userId && $this->created_at->diffInMinutes(now()) <= 15;
    }

    public function canBeDeletedBy($userId)
    {
        return $this->sender_id === $userId || $this->conversation->isAdmin($userId);
    }

    public function addAttachment($filePath, $fileName, $fileType, $fileSize, $mimeType = null)
    {
        return $this->attachments()->create([
            'file_name' => $fileName,
            'file_path' => $filePath,
            'file_type' => $fileType,
            'file_size' => $fileSize,
            'mime_type' => $mimeType,
        ]);
    }

    public function getAttachmentsByType($type)
    {
        return $this->attachments()->where('file_type', $type)->get();
    }

    public function hasImageAttachments()
    {
        return $this->attachments()->where('file_type', 'image')->exists();
    }

    public function hasFileAttachments()
    {
        return $this->attachments()->where('file_type', 'file')->exists();
    }
}
