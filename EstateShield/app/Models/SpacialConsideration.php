<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpacialConsideration extends Model
{
    use HasFactory;
    protected $fillable = [
        'special_needs',
        'certain_assets',
        'children_from',
        'business_owner',
        'domestic_partnership',
        'special_circumstances',
        'special_circumstances_explain',
        'foreign_citizen',
        'beneficiaries',
        'lack_financial',
        'charitable',
        'particularly_concerned',
        'significant_assets',
        'special_love_arrangement',
        'joint_business',
        'assets_outside',
        'outside_asset_name',
        'grandchildren_inheritance',
        'same_sex',
        'surrogacy_adoption',
        'arrangements_for_pets',
        'polyamorous_family',
        'relationships_certain_family',
        'user_id',
        'trust_id'
    ];

    public function dynamicConsideration()
    {
        return $this->hasMany(SpacialConsiderationDynamic::class, 'consideration_id');
    }
}
