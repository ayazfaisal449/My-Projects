<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class NotificationDetail extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'notification_details';

    protected $fillable = [
        'user_notification_id',
        'user_id',
        'status',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * The attributes that should be cast to native types.
     */
    protected $attributes = [
        'status' => 'Unseen',
    ];

    /**
     * Get the notification that owns this detail
     */
    public function notification(): BelongsTo
    {
        return $this->belongsTo(Notification::class, 'user_notification_id');
    }

    /**
     * Get the user that owns this notification detail
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope for unseen notifications
     */
    public function scopeUnseen($query)
    {
        return $query->where('status', 'Unseen');
    }

    /**
     * Scope for seen notifications
     */
    public function scopeSeen($query)
    {
        return $query->where('status', 'Seen');
    }

    /**
     * Scope for cleared notifications
     */
    public function scopeCleared($query)
    {
        return $query->where('status', 'Clear');
    }

    /**
     * Scope for active notifications (not deleted)
     */
    public function scopeActive($query)
    {
        return $query->whereNull('deleted_at');
    }

    /**
     * Check if notification is unseen
     */
    public function isUnseen(): bool
    {
        return $this->status === 'Unseen';
    }

    /**
     * Check if notification is seen
     */
    public function isSeen(): bool
    {
        return $this->status === 'Seen';
    }

    /**
     * Check if notification is cleared
     */
    public function isCleared(): bool
    {
        return $this->status === 'Clear';
    }

    /**
     * Mark as seen
     */
    public function markAsSeen(): bool
    {
        return $this->update(['status' => 'Seen']);
    }

    /**
     * Mark as cleared
     */
    public function markAsCleared(): bool
    {
        return $this->update(['status' => 'Clear']);
    }
}
