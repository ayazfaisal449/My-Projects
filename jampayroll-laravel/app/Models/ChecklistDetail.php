<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChecklistDetail extends Model
{
    protected $fillable = [
        'checklist_id',
        'assigned_to',
        'due_date',
        'priority',
        'description',
        'status'
    ];

    public function checklist(): BelongsTo 
    {
        return $this->belongsTo(Checklist::class, 'checklist_id');
    }

    public function user(): BelongsTo 
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
