<?php

namespace App\Models;

use App\Models\User;
use App\Models\Communication;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Conversation extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    public function communications()
    {
        return $this->hasMany(Communication::class)->latest();
    }

    public function lastMessage()
    {
        return $this->hasOne(Communication::class, 'id', 'last_message_id');
    }
}
