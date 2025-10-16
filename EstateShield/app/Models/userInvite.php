<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class userInvite extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'fname',
        'lname',
        'fullname',
        'email',
        'role_type',
        'contact',
        'added_by',
    ];
    function addedBy()  {

        return $this->belongsTo(User::class, 'added_by');
    }
}
