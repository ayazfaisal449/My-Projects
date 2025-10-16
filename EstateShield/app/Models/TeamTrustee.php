<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamTrustee extends Model
{
    use HasFactory;
    protected $fillable = [
        'trusrtee_name',
        'trusrtee_address',
        'trusrtee_responsibility',
        'trusrtee_financial_intelligence',
        'trusrtee_professional_expertise',
        'trusrtee_future_availability',
        'trusrtee_family_conflict',
        'trusrtee_cost',
        'financial_standing',
        'trusrtee_avg',
        'trusrtee_backup',
        'trusrtee_rank',
        'trusrtee_terms_conditions',
        'trusrtee_additional_criteria',
        'user_id',
        'trust_id'
    ];
}
