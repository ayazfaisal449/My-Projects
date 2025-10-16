<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamExecutor extends Model
{
    use HasFactory;
    protected $fillable = [
        'executor_name',
        'executor_address',
        'executor_health_availability',
        'executor_schedule',
        'executor_location',
        'executor_objectivity',
        'executor_my_heart',
        'executor_experties',
        'executor_decision_making',
        'executor_avg',
        'executor_backup',
        'executor_rank',
        'executor_terms_conditions',
        'executor_additional_criteria',
        'user_id',
        'trust_id',
        'sattlor_id'
    ];
}
