<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccuralPolicies extends Model
{
    protected $fillable = [
        'company_id',
        'created_by',
        'updated_by',
        'policy_name',
        'description',
        'year_of_experience'
    ];

    protected $casts = [
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    public function leaveTypes(): HasMany 
    {
        return $this->hasMany(AccuralPolicyLeaveType::class, 'accural_policy_id');
    }

    public function updatedByUser(): BelongsTo 
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function employees(): HasMany 
    {
        return $this->hasMany(Employee::class, 'policy_id');
    }
}

