<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SportType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'source',
        'created_by',
        'is_active',
        'icon',
        'description',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relationships
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function events()
    {
        return $this->hasMany(Event::class);
    }

    public function teams()
    {
        return $this->hasMany(Team::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_sport_types')
                    ->withPivot('source', 'is_active')
                    ->withTimestamps();
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeAdminCreated($query)
    {
        return $query->where('source', 'admin_created');
    }

    public function scopeUserCreated($query)
    {
        return $query->where('source', 'user_created');
    }

    public function scopeByCreator($query, $creatorId)
    {
        return $query->where('created_by', $creatorId);
    }

    public function scopePopular($query)
    {
        return $query->withCount(['events', 'teams'])
                    ->orderBy('events_count', 'desc')
                    ->orderBy('teams_count', 'desc');
    }

    // Boot method for auto-generating slug
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($sportType) {
            if (empty($sportType->slug)) {
                $sportType->slug = \Str::slug($sportType->name);
            }
        });

        static::updating(function ($sportType) {
            if ($sportType->isDirty('name') && empty($sportType->slug)) {
                $sportType->slug = \Str::slug($sportType->name);
            }
        });
    }

    // Accessors
    public function getIconUrlAttribute()
    {
        if ($this->icon) {
            return url('storage/' . $this->icon);
        }
        return url('images/default-sport-icon.png');
    }

    public function getEventCountAttribute()
    {
        return $this->events()->count();
    }

    public function getTeamCountAttribute()
    {
        return $this->teams()->count();
    }

    public function getUserCountAttribute()
    {
        return $this->users()->count();
    }

    // Methods
    public function isAdminCreated()
    {
        return $this->source === 'admin_created';
    }

    public function isUserCreated()
    {
        return $this->source === 'user_created';
    }

    public function canBeDeleted()
    {
        return $this->events()->count() === 0 && $this->teams()->count() === 0;
    }

    /**
     * Check if user can edit this sport type
     */
    public function canBeEditedBy($user)
    {
        return $user->hasRole('admin') || $this->created_by === $user->id;
    }

    /**
     * Check if user can delete this sport type
     */
    public function canBeDeletedBy($user)
    {
        return $user->hasRole('admin') || $this->created_by === $user->id;
    }

    /**
     * Get status display name
     */
    public function getStatusDisplayAttribute()
    {
        if ($this->is_active) {
            return 'Active';
        }
        return $this->source === 'user_created' ? 'Pending Approval' : 'Inactive';
    }
}
