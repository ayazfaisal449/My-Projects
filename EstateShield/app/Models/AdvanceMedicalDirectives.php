<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdvanceMedicalDirectives extends Model
{
    use HasFactory;
    protected $fillable = [
        'directives_life_sustaining_measure',
        'days_life_sustaining_measure',
        'sattlor_id',
        'directives_resuscitation',
        'directives_autopsy',
        'organ_donation',
        'donate_orgin_name',
        'donate_orgin_purpose',
        'directives_conflicts',
        'release_agent_liability',
        'Disposition_burial',
        'Disposition_cremation',
        'Disposition_mausolem',
        'funeral_arrangements_person',
        'arrangements_person_telephone',
        'arrangements_person_address',
        'funeral_service_name',
        'funeral_service_address',
        'pallbearers_name',
        'funeral_speaker',
        'requested_readings',
        'favorite_music',
        'burial_wardrobe',
        'directives_additional_througts',
        'user_id',
        'trust_id'
    ];
}
