<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhogetRealEstate extends Model
{
    use HasFactory;
    protected $fillable = [
        'realestate_id',
        'realestate_reveiver_name',
        'realestate_contingent_beneficiary',
        'realestate_reveiver_dob',
        'realestate_contingent_beneficiary_dob',
        'realestate_gift_percentage',
        'realestate_terms_conditions',
        'original_owner',
        'user_id',
        'trust_id'
    ];
    function assetRealEstate() {
        return $this->belongsTo(TrustRealEstate::class, 'realestate_id', 'id');

    }
}
