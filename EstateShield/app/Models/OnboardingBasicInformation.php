<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OnboardingBasicInformation extends Model
{
    use HasFactory;
    protected $fillable = [
        'trust_name',
        // 'special_needs',
        // 'minor',
        'user_id',
        'status',
    ];

    public function creators()
    {
        return $this->hasMany(BasicInfoCreator::class, 'basic_info_id');
    }

    public function beneficiaries()
    {
        return $this->hasMany(BasicInfoBeneficiar::class, 'basic_info_id')->where('type',1);
    }
    public function beneficiaries2()
    {
        return $this->hasMany(BasicInfoBeneficiar::class, 'basic_info_id')->where('type',2);
    }
    public function client()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
