<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BasicInfoCreator extends Model
{
    use HasFactory;
    protected $fillable = [
        'settlor_name',
        'settlor_dob',
        'settlor_taxID',
        'settlor_email',
        'monthly_income',
        'monthly_other_saving',
        'monthly_retirement_saving',
        'settlor_maritalStatus',
        'spouse_name',
        'spouse_dob',
        'basic_info_id',
    ];
}
