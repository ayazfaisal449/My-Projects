<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrustLifeInsurance extends Model
{
    use HasFactory;
    protected $fillable = [
        'insurance_unique_id',
        'insurance_company_name',
        'insurance_beneficiary_type',
        'insurance_policy_number',
        'insurance_death_benefit',
        'lifeinsurance_asset_type',
        'life_insurance_probate',
        'insurance_policy_owner',
        'who_life_insured',
        'insurance_entity_owns',
        'insurance_insured_person',
        'life_insurance_terms_conditions',
        'user_id',
        'trust_id',
    ];
    public function getLifeInsurance()
    {
        return $this->hasOne(WhogetLifeInsurance::class, 'insurance_company_id');
    }
}
