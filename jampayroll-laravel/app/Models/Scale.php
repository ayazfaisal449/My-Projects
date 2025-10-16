<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Scale extends Model
{
    protected $fillable = [
        'name',
        'company_id',
        'created_by',
        'field_type',
        'description',
    ];

    public function scaleItems(): HasMany 
    {
        return $this->hasMany(ScaleItem::class, 'scale_id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }
}
