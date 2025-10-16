<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Checklist extends Model
{
    protected $fillable = [
        'company_id',
        'created_by',
        'title',
        'status'
    ];

    public function user(): BelongsTo 
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    # Reation for group checklist
    public function checklistDetails(): HasMany 
    {
        return $this->hasMany(ChecklistDetail::class, 'checklist_id');
    }

    # Reation for individual checklist
    public function checklistDetail(): HasOne 
    {
        return $this->hasOne(ChecklistDetail::class, 'checklist_id');
    }
}
