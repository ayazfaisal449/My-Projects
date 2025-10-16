<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhoGetInsuranceGiftReceiver extends Model
{
    use HasFactory;
    protected $fillable = [
        'who_get_insurance_id',
        'trust_id',
        'beneficiary_id',
        'contingent_beneficiary',
        'contingent_beneficiary_dob',
        'spouse_settlor_id',
        'relationship_type',
        'relative_settlor',
        'gift_amount',
        'allocationMethod',
    ];

    public function whoGetBeneficiary(){
        return $this->belongsTo(BasicInfoBeneficiar::class, 'beneficiary_id','id');
    }
}
