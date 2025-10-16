<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarTypeTranslation extends Model
{
    use HasFactory;

    protected $fillable = [
        'car_type_id',
        'language_id',
        'description'
    ];

    /**
     * Get the car type that owns the translation.
     */
    public function carType()
    {
        return $this->belongsTo(CarType::class);
    }

    /**
     * Get the language that owns the translation.
     */
    public function language()
    {
        return $this->belongsTo(Language::class);
    }
}