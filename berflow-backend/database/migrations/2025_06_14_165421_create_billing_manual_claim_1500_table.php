<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('billing_manual_claim_1500', function (Blueprint $table) {
            $table->id();

            // Basic claim info
            $table->unsignedBigInteger('patient_id');
            $table->unsignedBigInteger('patient_insurance_id');
            $table->string('claim_number')->nullable();
            $table->string('status', 50)->default('pending');

            // Box 1 - Insurance Type
            $table->enum('insurance_type', [
                'medicare', 'tricare_campus', 'champva', 'group_health_plan',
                'feca_blk_lung', 'blue_shield', 'bcbs', 'other',
            ])->nullable();
            $table->string('insured_id_number', 100)->nullable(); // Box 1A

            // Box 2 - Patient Name
            $table->string('patient_first_name', 100)->nullable();
            $table->string('patient_middle_name', 100)->nullable();
            $table->string('patient_last_name', 100)->nullable();

            // Box 3 - Patient Birth Date/Sex
            $table->date('patient_birth_date')->nullable();
            $table->string('patient_gender', 100)->nullable();

            // Box 4 - Insured's Name
            $table->string('insured_first_name', 100)->nullable();
            $table->string('insured_middle_name', 100)->nullable();
            $table->string('insured_last_name', 100)->nullable();
            $table->string('insured_middle_initial', 100)->nullable();

            // Box 5 - Insured's Address
            $table->text('insured_address')->nullable();
            $table->string('insured_city', 100)->nullable();
            $table->string('insured_state', 100)->nullable();
            $table->string('insured_zip', 20)->nullable();
            $table->string('insured_phone', 20)->nullable();

            // Box 6 - Patient Relationship
            $table->string('patient_relationship', 50)->nullable();

            // Box 7 - Patient Address
            $table->text('patient_address')->nullable();
            $table->string('patient_city', 100)->nullable();
            $table->string('patient_state', 100)->nullable();
            $table->string('patient_zip', 20)->nullable();
            $table->string('patient_phone', 20)->nullable();

            // Box 8 - Reserved for NUCC
            // No data entry needed

            // Box 9 - Other Insured's Info
            $table->string('other_insured_last_name', 150)->nullable();
            $table->string('other_insured_first_name', 150)->nullable();
            $table->string('other_insured_middle_initial', 150)->nullable();
            $table->string('other_insured_policy_number', 100)->nullable(); // 9A
            $table->string('nucc_reserved_b', 100)->nullable();             // 9B
            $table->string('nucc_reserved_c', 100)->nullable();             // 9C
            $table->string('insurance_plan_name', 150)->nullable();         // 9D

            // Box 10 - Condition Related To
            $table->string('condition_related_to_1', 50)->nullable();
            $table->string('condition_related_to_2', 50)->nullable();
            $table->string('condition_related_to_3', 50)->nullable();
            $table->boolean('related_to_employment')->nullable(); // 10A
            $table->boolean('auto_accident')->nullable();         // 10B
            $table->string('accident_state', 20)->nullable();     // 10B State
            $table->boolean('other_accident')->nullable();        // 10C
            $table->text('claim_codes')->nullable();              // 10D

            // Box 11 - Insurance Policy Info
            $table->string('insured_policy_group', 100)->nullable();
            $table->date('insured_dob')->nullable();
            $table->string('insured_sex', 10)->nullable();
            $table->string('other_claim_id', 100)->nullable();        // 11B
            $table->string('insurance_plan_name_2', 150)->nullable(); // 11C
            $table->boolean('another_health_plan')->nullable();       // 11D

            // Box 12 - Patient Signature
            $table->boolean('patient_signature_authorized')->default(false);
            $table->date('patient_signature_date')->nullable();

            // Box 13 - Insured's Signature
            $table->boolean('insured_signature_authorized')->default(false);

            // Box 14 - Referring Physician
            $table->string('referring_physician_name', 150)->nullable();
            $table->string('referring_physician_info', 150)->nullable();

                                                               // Box 15 - Physician ID
            $table->string('physician_id_a', 100)->nullable(); // 15A
            $table->string('physician_id_b', 100)->nullable(); // 15B
            $table->string('physician_additional_info', 100)->nullable();

            // Box 16 - Hospitalization Dates
            $table->date('hospitalization_date_from')->nullable();
            $table->date('hospitalization_date_to')->nullable();
            $table->string('hospitalization_additional_info', 100)->nullable();

            // Box 17 - Reserved/Remarks
            $table->string('local_use_reserved', 100)->nullable();
            $table->text('remarks')->nullable();
            $table->string('specialty_option', 100)->nullable();

            // Box 18 - Outside Lab
            $table->boolean('outside_lab')->nullable();
            $table->string('lab_charges')->nullable();

            // Box 19 - Resubmission
            $table->string('resubmission_code', 50)->nullable();
            $table->string('original_ref_number', 100)->nullable();

            // Box 20 - Diagnosis Codes
            $table->text('diagnosis_code_a')->nullable();
            $table->text('diagnosis_code_b')->nullable();
            $table->text('diagnosis_code_c')->nullable();
            $table->text('diagnosis_code_d')->nullable();
            $table->text('diagnosis_code_e')->nullable();
            $table->text('diagnosis_code_f')->nullable();
            $table->text('diagnosis_code_g')->nullable();
            $table->text('diagnosis_code_h')->nullable();
            $table->text('diagnosis_code_i')->nullable();
            $table->text('diagnosis_code_j')->nullable();
            $table->text('diagnosis_code_k')->nullable();
            $table->text('diagnosis_code_l')->nullable();
            $table->boolean('icd_10_cm')->default(false);

            // Box 21 - Prior Authorization
            $table->string('prior_authorization_number', 100)->nullable();

            // Box 22 - Service Details
            $table->date('service_date_from')->nullable();
            $table->date('service_date_to')->nullable();
            $table->string('service_date_comment', 100)->nullable();
            $table->string('place_of_service_code', 20)->nullable();
            $table->string('cpt_code', 20)->nullable();
            $table->string('procedure_modifier_1', 10)->nullable();
            $table->string('procedure_modifier_2', 10)->nullable();
            $table->string('procedure_modifier_3', 10)->nullable();
            $table->string('diagnosis_pointer_e', 10)->nullable();
            $table->string('diagnosis_pointer_f', 10)->nullable();
            $table->string('service_units', 10)->nullable();
            $table->string('rendering_provider_id', 100)->nullable();
            $table->string('emg_code', 20)->nullable();
            $table->string('emg_code_k', 20)->nullable();
            $table->string('emg_code_l', 20)->nullable();
            $table->string('id_qualifier', 20)->nullable();

            // Box 23 - Federal Tax ID
            $table->string('federal_tax_id', 50)->nullable();
            $table->string('tax_id_type', 10)->nullable(); // 'ssn' or 'ein'

            // Box 24-28 - Account Info
            $table->string('patient_account_number', 100)->nullable();
            $table->boolean('accept_assignment')->default(true);
            $table->decimal('total_charges', 10, 2)->nullable();
            $table->decimal('amount_paid', 10, 2)->nullable();
            $table->string('nucc_reserved', 100)->nullable();

            // Box 29 - Physician Signature
            $table->string('physician_first_name', 100)->nullable();
            $table->string('physician_middle_initial', 5)->nullable();
            $table->string('physician_last_name', 100)->nullable();
            $table->string('physician_title', 50)->nullable();
            $table->date('physician_signature_date')->nullable();

            // Box 30 - Facility Info
            $table->string('facility_name', 150)->nullable();
            $table->string('facility_street', 150)->nullable();
            $table->string('facility_city', 100)->nullable();
            $table->string('facility_state', 100)->nullable();
            $table->string('facility_zip', 20)->nullable();
            $table->string('facility_npi', 50)->nullable();
            $table->string('facility_legacy_id', 50)->nullable();
            $table->string('facility_legacy_qualifier', 50)->nullable();

            // Box 31 - Billing Provider Info
            $table->string('billing_provider_name', 150)->nullable();
            $table->string('billing_provider_street', 150)->nullable();
            $table->string('billing_provider_city', 100)->nullable();
            $table->string('billing_provider_state', 100)->nullable();
            $table->string('billing_provider_zip', 20)->nullable();
            $table->string('billing_provider_phone', 20)->nullable();
            $table->string('billing_provider_npi', 50)->nullable();
            $table->string('billing_provider_legacy_id', 50)->nullable();
            $table->string('billing_provider_legacy_qualifier', 50)->nullable();

            // Payor field (top of form)
            $table->foreignId('user_id')->constrained();

            $table->string('payor', 100)->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('billing_manual_claim_1500');
    }
};
