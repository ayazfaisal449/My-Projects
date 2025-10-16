<?php
namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\File;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'username',
        'phone',
        'email',
        'password',
        'profile_picture',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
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
            'password'          => 'hashed',
        ];
    }

    public function businessInformation(): HasOne
    {
        return $this->hasOne(UserBusinessInformation::class, 'user_id');
    }

    public function brokers(): HasMany
    {
        return $this->hasMany(Broker::class, 'user_id');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'user_id');
    }

    // public function documents(): MorphMany
    // {
    //     return $this->morphMany(Document::class, 'documentable');
    // }

    public function paymentMethod(): HasOne
    {
        return $this->hasOne(PaymentMethod::class, 'user_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'user_id');
    }
    public function getUserPic(): string
    {
        $profile_picture = $this?->profile_picture ?? null;
        $picturePath     = public_path("portal/assets/upload/profile-images/{$profile_picture}");
        if (! empty($profile_picture) && File::exists($picturePath)) {
            return asset("portal/assets/upload/profile-images/{$profile_picture}");
        }

        return asset('portal/assets/images/user.png');
    }
    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    public function getFullNameAttribute()
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }
    public function stripeAccount()
    {
        return $this->hasOne(StripeAccount::class);
    }
    public function hasStripeAccount()
    {
        return $this->stripeAccount && $this->stripeAccount->is_enabled;
    }

    public function deleteWithRelations(): bool | null
    {

        $this->businessInformation()->delete();
        $this->invoices()->delete();
        $this->payments()->delete();
        $this->documents()->delete();
        $this->stripeAccount()->delete();
        return $this->delete();
    }
}
