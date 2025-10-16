<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'company_id',
        'created_by',
        'location_name',
        'location_address',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
