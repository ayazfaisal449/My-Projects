<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'sender_id',
        'receiver_id',
        'heading',
        'message',
        'notificationable_id',
        'notificationable_type',
        'is_read',
        'channel_name',
        'event_name',
        'stage'
    ];
    public function notificationable()
    {
        return $this->morphTo();
    }
    public function sender()
    {
        return $this->belongsTo(User::class,'sender_id','id')->withTrashed();;
    }
}
