<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('billing_manual_claim_ub04', function (Blueprint $table) {
            $table->engine = 'InnoDB ROW_FORMAT=DYNAMIC';
            $table->id();

            $table->unsignedBigInteger('patient_insurance_id');           // ========== PROVIDER INFORMATION (FL 1-5) ==========
            $table->string('billing_provider_name', 100)->nullable();     // FL 1
            $table->string('billing_provider_address1', 100)->nullable(); // FL 1a
            $table->string('billing_provider_address2', 100)->nullable(); // FL 1a
            $table->string('billing_provider_city', 50)->nullable();      // FL 1b
            $table->string('billing_provider_state', 20)->nullable();     // FL 1c
            $table->string('billing_provider_zip', 10)->nullable();       // FL 1d
            $table->string('billing_provider_phone', 15)->nullable();     // FL 1e
            $table->string('billing_provider_npi', 15)->nullable();       // FL 1f

            // Pay-to Provider (FL 2)
            $table->boolean('pay_to_provider_same_as_billing')->default(true);
            $table->string('pay_to_provider_name', 100)->nullable();
            $table->string('pay_to_provider_address', 100)->nullable();
            $table->string('pay_to_provider_city', 50)->nullable();
            $table->string('pay_to_provider_state', 20)->nullable();
            $table->string('pay_to_provider_zip', 10)->nullable();

                                                                      // ========== PATIENT INFORMATION (FL 6-13) ==========
            $table->string('patient_control_number', 50)->nullable(); // FL 3a
            $table->string('medical_record_number', 50)->nullable();  // FL 3b
            $table->string('type_of_bill', 4)->nullable();            // FL 4
            $table->string('federal_tax_number', 20)->nullable();     // FL 5
            $table->date('statement_period_from')->nullable();        // FL 6a
            $table->date('statement_period_through')->nullable();     // FL 6b

                                                                 // Patient Demographics
            $table->string('patient_last_name', 50)->nullable(); // FL 8a
            $table->string('patient_first_name', 50)->nullable();
            $table->string('patient_middle_initial', 1)->nullable();
            $table->string('patient_id_display', 50)->nullable(); // FL 8b
            $table->string('patient_address', 100)->nullable();   // FL 9a
            $table->string('patient_street', 100)->nullable();    // FL 9b
            $table->string('patient_city', 50)->nullable();       // FL 9c
            $table->string('patient_state', 20)->nullable();      // FL 9d
            $table->string('patient_zip', 10)->nullable();        // FL 9e
            $table->date('patient_dob')->nullable();              // FL 10
            $table->string('patient_sex', 1)->nullable();         // FL 11

                                                                // ========== ADMISSION INFORMATION (FL 13-15) ==========
            $table->date('admission_date')->nullable();         // FL 12
            $table->string('admission_hour', 10)->nullable();   // FL 13 (HR)
            $table->string('admission_type', 10)->nullable();   // FL 14 (TYPE)
            $table->string('admission_source', 10)->nullable(); // FL 15 (SRC)
            $table->string('discharge_hour', 10)->nullable();   // FL 18
            $table->string('patient_status', 10)->nullable();   // FL 19
            $table->json('condition_codes')->nullable();        // FL 16-27 (up to 12 codes)
            $table->string('accident_state', 10)->nullable();   // FL 29 (ACDT STATE)

                                                          // ========== OCCURRENCE CODES (FL 31-37) ==========
            $table->json('occurrence_codes')->nullable(); // FL 31-37 (code + date pairs)

                                                                    // ========== ADDRESS (FL 38) ==========
            $table->string('other_provider_name', 100)->nullable(); // FL 38
            $table->string('other_provider_address', 100)->nullable();
            $table->string('other_provider_city', 50)->nullable();
            $table->string('other_provider_state', 20)->nullable();
            $table->string('other_provider_zip', 10)->nullable();

                                                     // ========== VALUE CODES (FL 39-41) ==========
            $table->json('value_codes')->nullable(); // FL 39-41 (code + amount pairs)

                                                                     // ========== LINE ITEMS (FL 42-49) ==========
                                                                     // $table->json('revenue_codes')->nullable();               // FL 42 (array of revenue code objects)
                                                                     // $table->json('service_dates')->nullable();               // FL 45 (from/to dates per line)
                                                                     // $table->json('service_units')->nullable();               // FL 46 (units per line)
            $table->decimal('total_charges', 12, 2)->default(0);     // FL 47
            $table->decimal('total_non_covered', 12, 2)->default(0); // FL 48

                                                                      // ========== PAYER INFORMATION (FL 50-55) ==========
            $table->string('primary_payer_name', 100)->nullable();    // FL 50
            $table->string('primary_payer_id', 50)->nullable();       // FL 51
            $table->string('secondary_payer_name', 100)->nullable();  // FL 50
            $table->string('secondary_payer_id', 50)->nullable();     // FL 51
            $table->string('tertiary_payer_name', 100)->nullable();   // FL 50
            $table->string('tertiary_payer_id', 50)->nullable();      // FL 51
            $table->string('release_of_info', 20)->nullable();        // FL 52
            $table->string('assignment_of_benefits', 20)->nullable(); // FL 53

            // Prior Payments (FL 54)
            $table->decimal('prior_payments_primary', 12, 2)->nullable();
            $table->decimal('prior_payments_secondary', 12, 2)->nullable();
            $table->decimal('prior_payments_tertiary', 12, 2)->nullable();

            // Estimated Amount Due (FL 55)
            $table->decimal('est_amount_due_primary', 12, 2)->nullable();
            $table->decimal('est_amount_due_secondary', 12, 2)->nullable();
            $table->decimal('est_amount_due_tertiary', 12, 2)->nullable();

                                                                                // ========== PROVIDER INFO (FL 56-62) ==========
            $table->string('billing_provider_qualifier', 20)->nullable();       // FL 56
            $table->string('other_provider_qualifier_primary', 20)->nullable(); // FL 57
            $table->string('other_provider_qualifier_secondary', 20)->nullable();
            $table->string('other_provider_qualifier_tertiary', 20)->nullable();

            // Insured's Name (FL 58)
            $table->string('insured_name_primary', 100)->nullable();
            $table->string('insured_name_secondary', 100)->nullable();
            $table->string('insured_name_tertiary', 100)->nullable();

            // Provider Accepts Assignment (FL 59)
            $table->string('provider_accepts_assignment', 10)->nullable();

            // Patient Relationship (FL 60)
            $table->string('patient_relationship', 20)->nullable();

            // Insured Group Name (FL 61)
            $table->string('insured_group_name', 100)->nullable();

            // Insurance Group Number (FL 62)
            $table->string('insurance_group_number', 50)->nullable();

                                                                           // ========== AUTHORIZATION/EMPLOYER INFO (FL 63-65) ==========
            $table->string('treatment_auth_code_primary', 20)->nullable(); // FL 63
            $table->string('treatment_auth_code_secondary', 20)->nullable();
            $table->string('treatment_auth_code_tertiary', 20)->nullable();
            $table->string('document_control_number', 50)->nullable(); // FL 64
            $table->string('employer_related_info', 100)->nullable();  // FL 65

                                                                             // ========== DIAGNOSIS CODES (FL 66-70) ==========
            $table->string('principal_diagnosis_code', 10)->nullable();      // FL 66
            $table->string('admitting_diagnosis_code', 10)->nullable();      // FL 67
            $table->string('patient_reason_diagnosis_code', 10)->nullable(); // FL 70
            $table->json('other_diagnosis_codes')->nullable();               // FL 69 (up to 8 codes)
            $table->string('external_cause_of_injury', 10)->nullable();      // FL 72 (ECI)
            $table->string('pps_code', 10)->nullable();                      // FL 71

                                                         // ========== PROCEDURE CODES (FL 74-75) ==========
            $table->json('procedure_codes')->nullable(); // FL 74-75 (code + date pairs)

                                                                      // ========== PHYSICIAN INFO (FL 76-79) ==========
            $table->string('attending_provider_npi', 15)->nullable(); // FL 76
            $table->string('attending_provider_qualifier', 20)->nullable();
            $table->string('attending_provider_last_name', 50)->nullable();
            $table->string('attending_provider_first_name', 50)->nullable();

            $table->string('operating_provider_npi', 15)->nullable(); // FL 77
            $table->string('operating_provider_qualifier', 20)->nullable();
            $table->string('operating_provider_last_name', 50)->nullable();
            $table->string('operating_provider_first_name', 50)->nullable();

            $table->string('other_provider_npi', 15)->nullable(); // FL 78
            $table->string('other_provider_qualifier', 20)->nullable();
            $table->string('other_provider_id', 20)->nullable();
            $table->string('other_provider_last_name', 50)->nullable();
            $table->string('other_provider_first_name', 50)->nullable();

            $table->string('other_provider2_npi', 15)->nullable(); // FL 79
            $table->string('other_provider2_qualifier', 20)->nullable();
            $table->string('other_provider2_id', 20)->nullable();
            $table->string('other_provider2_last_name', 50)->nullable();
            $table->string('other_provider2_first_name', 50)->nullable();

                                                 // ========== REMARKS (FL 80) ==========
            $table->text('remarks')->nullable(); // FL 80

            $table->string('status', 50)->default('pending'); // ========== CODE CODE FIELD (FL 81) ==========
            $table->json('cc_codes')->nullable();             // FL 81 (a-d)

            // ========== RELATIONSHIPS ==========
            $table->foreignId('patient_id')->constrained();
            $table->foreignId('user_id')->constrained();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('billing_manual_claim_ub04');
    }
};
