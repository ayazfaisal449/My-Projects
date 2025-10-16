<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IpHistory extends Model
{
    use HasFactory;
    protected $fillable = [
        'ip_address',
        'mac_address',
        'device_fingerprint',
        'user_id',
        'description',
    ];
}
