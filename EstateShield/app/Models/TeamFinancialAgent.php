<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamFinancialAgent extends Model
{
    use HasFactory;
    protected $fillable = [
        'financial_agent_name',
        'sattlor_id',
        'financial_agent_address',
        'financial_agent_availability',
        'financial_agent_schedule',
        'financial_agent_location',
        'financial_agent_decision_making',
        'financial_agent_expertise',
        'financial_agent_trustworthiness',
        'financial_agent_other',
        'financial_agent_rolemodel',
        'financial_agent_avg',
        'financial_agent_backup',
        'financial_agent_rank',
        'financial_terms_conditions',
        'financial_additional_criteria',
        'user_id',
        'trust_id'
    ];
}
