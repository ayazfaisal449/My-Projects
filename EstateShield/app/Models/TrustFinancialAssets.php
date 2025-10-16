<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrustFinancialAssets extends Model
{
    use HasFactory;
    protected $fillable = [
        'financial_unique_id',
        'financial_institute_name',
        'financial_account_type',
        'financial_account_number',
        'financial_account_beneficiary',
        'asset_finance_estimated',
        'financial_asset_type',
        'assets_finance_probate',
        'financial_entity_owns',
        'finance_assets_terms_conditions',
        'user_id',
        'trust_id',
    ];
    public function getFinancialInstitute()
    {
        return $this->hasOne(WhogetFinancialAsset::class, 'financial_institute_id');
    }
}
