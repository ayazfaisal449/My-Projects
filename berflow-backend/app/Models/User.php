<?php
namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Admin;
use App\Models\Communication;
use App\Models\Doctor;
use App\Models\Hospital;
use App\Models\Nurse;
use App\Models\Owner;
use App\Models\Patient;
use App\Models\Pharmacy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\File;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes, HasRoles, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */

    protected $fillable = [
        'type',
        'first_name',
        'last_name',
        'email',
        'password',
        'added_by',
        'profile_picture',
        'google_access_token',
        'google_refresh_token',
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

    public function admin()
    {
        return $this->hasOne(Admin::class);
    }
    public function owner()
    {
        return $this->hasOne(Owner::class);
    }
    public function pharmacy()
    {
        return $this->hasOne(Pharmacy::class);
    }
    public function doctor()
    {
        return $this->hasOne(Doctor::class);
    }
    public function patient()
    {
        return $this->hasOne(Patient::class);
    }
    public function hospital()
    {
        return $this->hasOne(Hospital::class);
    }

    public function hospitals()
    {
        return $this->hasMany(Hospital::class);
    }
    public function sentMessages()
    {
        return $this->morphMany(Communication::class, 'sender');
    }

    // Messages received by this user
    public function receivedMessages()
    {
        return $this->morphMany(Communication::class, 'receiver');
    }

    // Chat history with another user (helper method)
    public function chatWith(User $otherUser)
    {
        return Communication::betweenUsers($this, $otherUser)
            ->latest()
            ->get();
    }

    // Mark all messages as read from a specific sender
    public function markMessagesAsReadFrom($senderId, $senderType)
    {
        $this->receivedMessages()
            ->where('sender_id', $senderId)
            ->where('sender_type', $senderType)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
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

    public function addedUsers()
    {
        return $this->hasMany(User::class, 'added_by');
    }

    public function nurses()
    {
        return $this->hasMany(Nurse::class, 'added_by');
    }
    public function addedHospitals()
    {
        return $this->hasManyThrough(
            \App\Models\Hospital::class, // Final model (Hospital)
            \App\Models\User::class,     // Intermediate model (users added by this user)
            'added_by',                  // Foreign key on intermediate model (users table)
            'user_id',                   // Foreign key on Hospital model
            'id',                        // Local key on this User model (current logged-in user)
            'id'                         // Local key on intermediate model (users)
        );
    }

    public function addedBy()
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    // user subscription relationship
    public function paymentMethods()
    {
        return $this->hasMany(PaymentMethod::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(UserSubscription::class);
    }

    public function activeSubscription()
    {
        return $this->hasOne(UserSubscription::class)
            ->where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>', now());
            });
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function hasActiveSubscription()
    {
        return $this->activeSubscription()->exists();
    }

    public function defaultPaymentMethod()
    {
        return $this->hasOne(PaymentMethod::class)->where('is_default', true);
    }
    public function paymentCustomer(): HasOne
    {
        return $this->hasOne(PaymentCustomer::class);
    }
    public function getCurrentSubscription()
    {
        return $this->activeSubscription;
    }
    public function getPrimaryRole(): string
    {

        if ($this->hasRole('owner')) {
            return 'owner';
        } elseif ($this->hasRole('doctor')) {
            return 'doctor';
        } elseif ($this->hasRole('pharmacy')) {
            return 'pharmacy';
        } elseif ($this->hasRole('hospital')) {
            return 'hospital';
        }

        $firstRole = $this->roles->first();
        return $firstRole ? $firstRole->name : 'user';
    }

    public function notificationDetails(): HasMany
    {
        return $this->hasMany(NotificationDetail::class);
    }

    /**
     * Get unseen notifications for this user
     */
    public function unseenNotifications(): HasMany
    {
        return $this->hasMany(NotificationDetail::class)->where('status', 'Unseen')->whereNull('deleted_at');
    }

    /**
     * Get unseen notifications count
     */
    public function getUnseenNotificationsCountAttribute(): int
    {
        return $this->unseenNotifications()->count();
    }

}
