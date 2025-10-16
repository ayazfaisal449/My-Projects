<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhogetAutoMobile extends Model
{
    use HasFactory;
    protected $fillable = [
        'automobile_asset_name',
        'vehicle_identification_number',
        'vehicle_location',
        'vehicle_Serial_number',
        'automobile_owner',
        'automobile_asset_receiver',
        'automobile_asset_contingent_beneficiary',
        'automobile_asset_gift_percentage',
        'automobile_terms_conditions',
        'user_id',
        'trust_id'
    ];

}
