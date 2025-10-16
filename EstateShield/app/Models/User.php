<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles,SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'full_name',
        'image',
        'contact',
        'otp',
        'otp_status',
        'otp_expiry_time',
        'address',
        'email',
        'password',
        'dob',
        'added_by',
        'zip_code',
        'state',
        'city',
        'onboarding_completed_steps',
        'employer_group_name',
        'description',
        'promotional_sms_status',
        'package_id',
        'client_case_type'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function Subscription(){
        return $this->hasOne(Subscription::class);
    }

    public function plan(){
        return $this->hasOne(Plan::class, 'id', 'package_id');
    }
    public function addedBy(){
        return $this->belongsTo(User::class, 'added_by', 'id');
    }
}
