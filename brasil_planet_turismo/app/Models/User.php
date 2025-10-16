<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Supplier;
use App\Models\StaffDetail;
use Illuminate\Support\Facades\File;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * @method static where(string $string, string $string1)
 */
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = ['name', 'email', 'password', 'type', 'status', 'contact_no', 'contact_emails', 'added_by'];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = ['password', 'remember_token'];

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

    public function getUserPic(): string
    {
        $profile = $this?->profile ?? null;
        $picturePath = public_path("portal/assets/upload/profile-images/{$profile}");

        if (!empty($profile) && File::exists($picturePath)) {
            return asset("portal/assets/upload/profile-images/{$profile}");
        }

        return asset('portal/assets/images/user.png');
    }

    public function isAdmin(): bool
    {
        return $this->type === 'Admin';
    }

    public function isSupplier(): bool
    {
        return $this->type === 'Supplier';
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    public function supplier()
    {
        return $this->hasOne(Supplier::class);
    }

    public function staff()
    {
        return $this->hasOne(StaffDetail::class);
    }

    public function addedBy()
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    public function addedUsers()
    {
        return $this->hasMany(User::class, 'added_by');
    }

    public function staffMembers()
    {
        return $this->hasMany(User::class, 'added_by')->where('type', 'Staff');
    }

    /**
     * Get contact emails as array
     */
    public function getContactEmailsArray(): array
    {
        if (empty($this->contact_emails)) {
            return [];
        }
        
        return array_map('trim', explode(',', $this->contact_emails));
    }

    /**
     * Check if user has contact emails
     */
    public function hasContactEmails(): bool
    {
        return !empty($this->contact_emails);
    }
}
