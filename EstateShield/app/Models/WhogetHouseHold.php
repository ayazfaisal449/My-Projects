<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhogetHouseHold extends Model
{
    use HasFactory;
    protected $fillable = [
        'household_asset_name',
        'household_owner',
        'household_asset_receiver',
        'household_asset_contigent_beneficiary',
        'household_asset_gift_percentage',
        'household_terms_conditions',
        'user_id',
        'trust_id'
    ];
}
