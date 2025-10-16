<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamGuardian extends Model
{
    use HasFactory;
    protected $fillable = [
        'guardian_name',
        'guardian_address',
        'guardian_child_love',
        'guardian_lifestyle',
        'guardian_health',
        'guardian_environment',
        'guardian_trustworthiness',
        'guardian_location',
        'guardian_attention',
        'guardian_rolemodel',
        'guardian_love',
        'guardian_avg',
        'guardian_backup',
        'guardian_rank',
        'guardian_terms_conditions',
        'guardian_additional_criteria',
        'user_id',
        'trust_id'
    ];
}
