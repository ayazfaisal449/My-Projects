<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Deducation extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'created_by',
        'deducation_name',
        'amount',
        'amount_currency',
        'threshold',
        'threshold_currency',
        'frequency',
        'start_date',
        'end_date',
        'deduction_type',
        'status',
    ];

    // Add casts for time fields if needed
    protected $casts = [
        // 'shift_start' => 'datetime:H:i',
        // 'shift_end' => 'datetime:H:i',
        // 'break_start' => 'datetime:H:i',
        // 'break_end' => 'datetime:H:i',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function adjustments(): MorphMany
    {
        return $this->morphMany(PayrollItemAdjustment::class, 'adjustable');
    }
}
