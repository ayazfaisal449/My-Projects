<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'team_id',
        'user_id',
        'role_in_team',
        'status',
        'invited_by',
        'invited_at',
        'responded_at',
        'joined_at',
        'invitation_message',
        'rejection_reason',
    ];

    protected $casts = [
        'invited_at' => 'datetime',
        'responded_at' => 'datetime',
        'joined_at' => 'datetime',
    ];

    // Relationships
    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function inviter()
    {
        return $this->belongsTo(User::class, 'invited_by');
    }

    // Scopes
    public function scopeAccepted($query)
    {
        return $query->where('status', 'accepted');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeRemoved($query)
    {
        return $query->where('status', 'removed');
    }

    public function scopeOwners($query)
    {
        return $query->where('role_in_team', 'owner');
    }

    public function scopeManagers($query)
    {
        return $query->where('role_in_team', 'manager');
    }

    public function scopeRegularMembers($query)
    {
        return $query->where('role_in_team', 'member');
    }

    // Accessors
    public function getIsAcceptedAttribute()
    {
        return $this->status === 'accepted';
    }

    public function getIsPendingAttribute()
    {
        return $this->status === 'pending';
    }

    public function getIsRejectedAttribute()
    {
        return $this->status === 'rejected';
    }

    public function getIsRemovedAttribute()
    {
        return $this->status === 'removed';
    }

    public function getIsOwnerAttribute()
    {
        return $this->role_in_team === 'owner';
    }

    public function getIsManagerAttribute()
    {
        return $this->role_in_team === 'manager';
    }

    public function getIsRegularMemberAttribute()
    {
        return $this->role_in_team === 'member';
    }

    public function getCanManageAttribute()
    {
        return $this->is_owner || $this->is_manager;
    }

    public function getCanEditAttribute()
    {
        return $this->is_owner;
    }

    // Methods
    public function accept()
    {
        $this->update([
            'status' => 'accepted',
            'responded_at' => now(),
            'joined_at' => now(),
        ]);
    }

    public function reject($reason = null)
    {
        $this->update([
            'status' => 'rejected',
            'responded_at' => now(),
            'rejection_reason' => $reason,
        ]);
    }

    public function remove()
    {
        $this->update([
            'status' => 'removed',
            'responded_at' => now(),
        ]);
    }

    public function promoteToManager()
    {
        if ($this->is_owner) {
            return false; // Owner cannot be promoted to manager
        }
        
        $this->update(['role_in_team' => 'manager']);
        return true;
    }

    public function demoteToMember()
    {
        if ($this->is_owner) {
            return false; // Owner cannot be demoted
        }
        
        $this->update(['role_in_team' => 'member']);
        return true;
    }

    public function transferOwnership($newOwnerId)
    {
        if (!$this->is_owner) {
            return false; // Only current owner can transfer ownership
        }

        // Find the new owner member
        $newOwner = $this->team->members()->where('user_id', $newOwnerId)->first();
        if (!$newOwner) {
            return false; // New owner must be a team member
        }

        // Update roles
        $this->update(['role_in_team' => 'member']);
        $newOwner->update(['role_in_team' => 'owner']);

        return true;
    }

    public function canBePromoted()
    {
        return $this->is_regular_member && $this->is_accepted;
    }

    public function canBeDemoted()
    {
        return $this->is_manager && $this->is_accepted;
    }

    public function canBeRemoved()
    {
        return !$this->is_owner && $this->is_accepted;
    }

    public function isActiveMember()
    {
        return $this->is_accepted && !$this->is_removed;
    }

    public function getRoleDisplayNameAttribute()
    {
        return ucfirst(str_replace('_', ' ', $this->role_in_team));
    }
}
