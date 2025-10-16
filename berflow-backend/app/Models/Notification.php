<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notification extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'notifications';

    protected $fillable = [
        'notification',
        'excluded_user_id',
        'specified_user_id',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $casts = [
        'created_at'        => 'datetime',
        'updated_at'        => 'datetime',
        'deleted_at'        => 'datetime',
        'excluded_user_id'  => 'array',
        'specified_user_id' => 'array',
    ];

    /**
     * Get all notification details for this notification
     */
    public function notificationDetails(): HasMany
    {
        return $this->hasMany(NotificationDetail::class, 'user_notification_id');
    }

    /**
     * Get excluded user IDs as array
     */
    public function getExcludedUserIdsAttribute()
    {
        if (empty($this->excluded_user_id)) {
            return [];
        }

        // Check if it's JSON encoded array
        $decoded = json_decode($this->excluded_user_id, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return $decoded;
        }

        // Otherwise treat as single ID
        return [$this->excluded_user_id];
    }

    /**
     * Get specified user IDs as array
     */
    public function getSpecifiedUserIdsAttribute()
    {
        if (empty($this->specified_user_id)) {
            return [];
        }

        // Check if it's JSON encoded array
        $decoded = json_decode($this->specified_user_id, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return $decoded;
        }

        // Otherwise treat as single ID
        return [$this->specified_user_id];
    }

    /**
     * Get the count of users who received this notification
     */
    public function getRecipientCountAttribute()
    {
        return $this->notificationDetails()->count();
    }

    /**
     * Get the count of users who have seen this notification
     */
    public function getSeenCountAttribute()
    {
        return $this->notificationDetails()->where('status', 'Seen')->count();
    }

    /**
     * Get the count of users who haven't seen this notification
     */
    public function getUnseenCountAttribute()
    {
        return $this->notificationDetails()->where('status', 'Unseen')->count();
    }
}
