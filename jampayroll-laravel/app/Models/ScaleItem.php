<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScaleItem extends Model
{
    protected $fillable = [
        'scale_id',
        'option',
        'score',
    ];

    public function scale(): BelongsTo 
    {
        return $this->belongsTo(Scale::class, 'scale_id');
    }
}
