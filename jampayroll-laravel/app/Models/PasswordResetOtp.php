<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PasswordResetOtp extends Model
{
    protected $fillable = [
        'email',
        'otp',
        'request',
        'new_password',
        'token',
        'expires_at',
        'verified_at',
    ];
}
