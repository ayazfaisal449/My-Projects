<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamHealthcareAgent extends Model
{
    use HasFactory;
    protected $fillable = [
        'healthcare_agent_name',
        'sattlor_id',
        'healthcare_agent_address',
        'healthcare_agent_telephone',
        'healthcare_agent_mobile',
        'healthcare_agent_objectivity',
        'healthcare_agent_carry_wishes',
        'healthcare_agent_conflict_interest',
        'healthcare_agent_well_being',
        'healthcare_agent_trustworthiness',
        'healthcare_agent_other',
        'healthcare_agent_rolemodel',
        'healthcare_agent_avg',
        'healthcare_agent_backup',
        'healthcare_agent_rank',
        'healthcare_terms_conditions',
        'healthcare_additional_criteria',
        'user_id',
        'trust_id'
    ];
}
