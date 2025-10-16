<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('trust_life_insurances', function (Blueprint $table) {
            $table->id();
            $table->text('insurance_unique_id')->nullable();
            $table->string('insurance_company_name')->nullable();
            $table->string('insurance_beneficiary_type')->nullable();
            $table->string('insurance_policy_number')->nullable();
            $table->string('insurance_death_benefit')->default(0);
            $table->string('insurance_policy_owner')->nullable();
            $table->string('insurance_insured_person')->nullable();
            $table->string('who_life_insured')->nullable();
            $table->string('insurance_entity_owns')->nullable();
            $table->string('lifeinsurance_asset_type')->nullable()->comment('1:trust asset ,2:non-arust asset');;
            $table->string('life_insurance_probate')->default(1)->comment('1:yes ,0:no');
            $table->text('life_insurance_terms_conditions')->nullable();
            $table->string('user_id')->comment('fk of users table');
            $table->string('trust_id')->comment('fk of onboarding_basic_information  table which is trust');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('trust_life_insurances');
    }
};
