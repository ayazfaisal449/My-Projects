<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhogetFinancialAsset extends Model
{
    use HasFactory;
    protected $fillable = [
        'financial_institute_id',
        'financial_assets_receiver',
        'financial_contigent_beneficiary',
        'financial_gift_percentage',
        'financial_terms_conditions',
        'financial_allocation_method',
        'financial_trustee_discretion',
        'original_owner',
        'user_id',
        'trust_id'
    ];

}
