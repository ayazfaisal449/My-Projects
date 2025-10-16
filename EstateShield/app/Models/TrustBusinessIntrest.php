<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrustBusinessIntrest extends Model
{
    use HasFactory;
    protected $fillable = [
        'business_unique_id',
        'asset_business_name',
        'asset_business_owned',
        'asset_business_ownership',
        'business_entity_owns',
        'asset_business_estimated',
        'business_asset_type',
        'assets_business_probate',
        'business_assets_terms_conditions',
        'user_id',
        'trust_id',
    ];
    public function getBusiness()
    {
        return $this->hasOne(WhogetBusinessInterest::class, 'business_intrest_id');
    }
}
