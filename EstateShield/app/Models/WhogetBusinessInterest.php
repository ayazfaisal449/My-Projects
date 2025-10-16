<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhogetBusinessInterest extends Model
{
    use HasFactory;
    protected $fillable = [
        'business_intrest_id',
        'business_receiver_name',
        'business_contingent_beneficiary',
        'business_receiver_dob',
        'business_contingent_beneficiary_dob',
        'business_gift_percentage',
        'business_terms_conditions',
        'original_owner',
        'user_id',
        'trust_id'
    ];

    public function businessInterest(){
        return $this->belongsTo(TrustBusinessIntrest::class,'business_intrest_id','id');
    }
}
