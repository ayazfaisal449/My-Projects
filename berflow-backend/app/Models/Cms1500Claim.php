<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cms1500Claim extends Model
{
    use HasFactory;

    protected $table = 'billing_manual_claim_1500';

    protected $fillable = [
        'patient_id',
        'user_id',
        'patient_insurance_id',
        'payor',

        'insurance_type',
        'insured_id_number',

        'patient_first_name',
        'patient_middle_name',
        'patient_last_name',
        'patient_birth_date',
        'patient_gender',
        'patient_address',
        'patient_city',
        'patient_state',
        'patient_zip',
        'patient_phone',

        'insured_last_name',
        'insured_first_name',
        'insured_middle_initial',
        'insured_address',
        'insured_city',
        'insured_state',
        'insured_zip',
        'insured_phone',
        'insured_dob',
        'insured_sex',
        'patient_relationship',
        'insured_policy_group',

        'other_insured_last_name',
        'other_insured_first_name',
        'other_insured_middle_initial',
        'other_insured_policy_number',
        'nucc_reserved_b',
        'nucc_reserved_c',
        'insurance_plan_name',

        'condition_related_to_1',
        'condition_related_to_2',
        'condition_related_to_3',
        'related_to_employment',
        'auto_accident',
        'accident_state',
        'other_accident',
        'claim_codes',

        'patient_signature_authorized',
        'patient_signature_date',
        'insured_signature_authorized',

        'referring_physician_name',
        'referring_physician_info',
        'physician_id_a',
        'physician_id_b',
        'hospitalization_date_from',
        'hospitalization_date_to',
        'remarks',

        'diagnosis_code_a',
        'diagnosis_code_b',
        'diagnosis_code_c',
        'diagnosis_code_d',
        'diagnosis_code_e',
        'diagnosis_code_f',
        'diagnosis_code_g',
        'diagnosis_code_h',
        'diagnosis_code_i',
        'diagnosis_code_j',
        'diagnosis_code_k',
        'diagnosis_code_l',
        'icd_10_cm',

        'service_date_from',
        'service_date_to',
        'service_date_comment',
        'place_of_service_code',
        'cpt_code',
        'procedure_modifier_1',
        'procedure_modifier_2',
        'procedure_modifier_3',
        'diagnosis_pointer_e',
        'diagnosis_pointer_f',
        'service_units',
        'rendering_provider_id',
        'id_qualifier',
        'emg_code',
        'emg_code_k',
        'emg_code_l',

        'federal_tax_id',
        'tax_id_type',
        'patient_account_number',
        'accept_assignment',
        'total_charges',
        'amount_paid',
        'nucc_reserved',
        'outside_lab',
        'lab_charges',
        'resubmission_code',
        'original_ref_number',
        'local_use_reserved',
        'specialty_option',
        'prior_authorization_number',

        'physician_last_name',
        'physician_first_name',
        'physician_middle_initial',
        'physician_title',
        'physician_signature_date',

        'facility_name',
        'facility_street',
        'facility_city',
        'facility_state',
        'facility_zip',
        'facility_npi',
        'facility_legacy_id',
        'facility_legacy_qualifier',

        'billing_provider_name',
        'billing_provider_street',
        'billing_provider_city',
        'billing_provider_state',
        'billing_provider_zip',
        'billing_provider_phone',
        'billing_provider_npi',
        'billing_provider_legacy_id',
        'billing_provider_legacy_qualifier',

        'insurance_plan_name_2',
        'another_health_plan',
        'other_claim_id',
        'physician_additional_info',
        'hospitalization_additional_info',
    ];

    protected $casts = [
        'patient_birth_date'           => 'date',
        'insured_dob'                  => 'date',
        'patient_signature_date'       => 'date',
        'physician_signature_date'     => 'date',
        'service_date_from'            => 'date',
        'service_date_to'              => 'date',
        'hospitalization_date_from'    => 'date',
        'hospitalization_date_to'      => 'date',
        'related_to_employment'        => 'boolean',
        'auto_accident'                => 'boolean',
        'other_accident'               => 'boolean',
        'patient_signature_authorized' => 'boolean',
        'insured_signature_authorized' => 'boolean',
        'accept_assignment'            => 'boolean',
        'total_charges'                => 'decimal:2',
        'amount_paid'                  => 'decimal:2',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function insuranceProvider()
    {
        return $this->belongsTo(PatientInsurance::class);
    }

}
