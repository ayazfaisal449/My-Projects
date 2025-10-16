<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    const STATUS_PENDING = 'pending';
    const STATUS_SENT = 'sent';
    const STATUS_DELIVERED = 'delivered';
    const STATUS_OPENED = 'opened';
    const STATUS_READ = 'read';
    const STATUS_FAILED = 'failed';

    protected $fillable = [
        'user_id',
        'onesignal_id',
        'message',
        'data',
        'status',
        'opened_at'
    ];

    protected $casts = [
        'data' => 'array',
        'opened_at' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
