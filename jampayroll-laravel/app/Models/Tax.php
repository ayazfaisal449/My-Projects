<?php

namespace App\Models;

use App\Models\Company;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tax extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'created_by',
        'tax_name',
        'tax_amount',
        'amount_currency',
        'tax_threshold',
        'threshold_currency',
    ];

    // Add casts for time fields if needed
    protected $casts = [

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
