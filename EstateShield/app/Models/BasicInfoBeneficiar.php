<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BasicInfoBeneficiar extends Model
{
    use HasFactory;
    protected $fillable = [
        'beneficiary_name',
        'beneficiary_dob',
        'beneficiary_taxID',
        'relative_to_settlor',
        'relative_which_settlor',
        'special_needs',
        'minor',
        'basic_info_id',
        'type',
        'beneficiary_type'
    ];
}
