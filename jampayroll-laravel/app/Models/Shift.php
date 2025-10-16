<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Carbon\Carbon;

class Shift extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'created_by',
        'title',
        'shift_start',
        'shift_end',
        'break_start',
        'break_end'
    ];

    // Add casts for time fields if needed
    // protected $casts = [
    //     'shift_start' => 'datetime:H:i',
    //     'shift_end' => 'datetime:H:i',
    //     'break_start' => 'datetime:H:i',
    //     'break_end' => 'datetime:H:i',
    // ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function getShiftStartAttribute($value)
    {
        return Carbon::parse($value)->format('h:i A');
    }

    public function getShiftEndAttribute($value)
    {
        return Carbon::parse($value)->format('h:i A');
    }

    public function getBreakStartAttribute($value)
    {
        return Carbon::parse($value)->format('h:i A');
    }

    public function getBreakEndAttribute($value)
    {
        return Carbon::parse($value)->format('h:i A');
    }
}
