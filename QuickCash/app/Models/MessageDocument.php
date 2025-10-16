<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MessageDocument extends Model
{
    protected $fillable = [
        'message_id',
        'name',
        'type',
        'extension',
        'path',
    ];

    public function message(): BelongsTo 
    {
        return $this->belongsTo(Message::class, 'message_id');
    }
}
