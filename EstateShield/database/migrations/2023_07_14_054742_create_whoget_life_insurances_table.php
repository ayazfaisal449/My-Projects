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
        Schema::create('whoget_life_insurances', function (Blueprint $table) {
            $table->id();
            $table->string('insurance_company_id')->nullable()->comment('fk of trust_life_insurances table');;
            $table->string('life_insurance_receiver')->nullable();
            $table->string('insurance_contingent_beneficiary')->nullable();
            $table->string('insurance_gift_percentage')->nullable();
            $table->text('insurance_terms_conditions')->nullable();
            $table->string('original_owner')->nullable();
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
        Schema::dropIfExists('whoget_life_insurances');
    }
};
