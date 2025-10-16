<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PayrollItemAdjustment extends Model
{
    protected $fillable = [
        'payroll_item_id',
        'type',
        'amount',
    ];

    public function adjustable(): MorphTo
    {
        return $this->morphTo();
    }

    public function payrollItem(): BelongsTo
    {
        return $this->belongsTo(PayrollItem::class);
    }
}
