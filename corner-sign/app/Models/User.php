<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\File;
use Laravel\Passport\HasApiTokens;

/**
 * @method static where(string $string, mixed $email)
 */
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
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
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getNameAttribute(): string
    {
        return $this->full_name;
    }


    public function getUserPic(): string
    { 
        $profile = $this->userDetailInfo?->profile ?? null;
        $picturePath = public_path("portal/assets/upload/profile-images/{$profile}");

        if (isset($this->provider) && $this->provider != null && $this->userDetailInfo?->image_upload_by == 'thirdparty' && !empty($profile)) {
            return $profile;
        } else if($this->userDetailInfo?->image_upload_by == 'custom' && !empty($profile) && File::exists($picturePath)) {
            return asset("portal/assets/upload/profile-images/{$profile}");
        } else {
            return asset('portal/assets/img/no-image.png');
        }
    }

    public function userDetailInfo(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(UserDetail::class, 'id', 'user_id');
    }

    public function sender(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Chat::class, 'sender_id');
    }
    public function reciever(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Chat::class, 'reciever_id');
    }

    //Notification related
    public function notifications(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function unreadNotifications()
    {
        return $this->notifications()
            ->where(function ($query) {
                $query->where('status', 'pending')
                    ->orWhereNull('opened_at');
            });
    }
}
