<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhogetLifeInsurance extends Model
{
    use HasFactory;
    protected $fillable = [
        'insurance_company_id',
        'life_insurance_receiver',
        'insurance_contingent_beneficiary',
        'insurance_gift_percentage',
        'insurance_terms_conditions',
        'insurance_trustee_discretion',
        'insurance_allocation_method',
        'original_owner',
        'user_id',
        'trust_id'
    ];
}
