<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PasswordResetCode extends Model
{
    protected $fillable = ['email', 'code', 'created_at', 'token'];

    public $timestamps = false;
    protected $casts   = [
        'created_at' => 'datetime',
    ];
    public function isExpired()
    {
        $expirationTime = config('auth.passwords.users.expire', 60);
        return $this->created_at->addMinutes($expirationTime)->isPast();
    }
}
