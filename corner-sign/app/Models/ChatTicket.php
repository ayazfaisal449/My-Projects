<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChatTicket extends Model
{
    //
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'order_id',
        'agent_id',
        'driver_id',
        'status',
    ];

    public function messages()
    {
        return $this->hasMany(Chat::class, 'chat_ticket_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }
}
