<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrustRealEstate extends Model
{
    use HasFactory;
    protected $fillable = [
        'asset_unique_id',
        'asset_realestate_address',
        'realestate_id_number',
        'realestate_property_owned',
        'realestate_entity_owned',
        'realestate_estimated',
        'realestate_ownership_percentage',
        'realestate_asset_type',
        'realestate_probate',
        'realestate_terms_conditions',
        'user_id',
        'trust_id',
    ];
    public function getRealEstate()
    {
        return $this->hasOne(WhogetRealEstate::class, 'realestate_id');
    }

}
