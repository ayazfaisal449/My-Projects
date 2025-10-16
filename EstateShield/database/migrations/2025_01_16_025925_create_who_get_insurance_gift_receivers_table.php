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
        Schema::create('who_get_insurance_gift_receivers', function (Blueprint $table) {
            $table->id();
            $table->string('who_get_insurance_id')->nullable()->comment('fk of whoget_life_insurances table');;
            $table->string('trust_id')->nullable()->comment('fk of onboarding_basic_information  table which is trust');
            $table->string('beneficiary_id')->nullable();
            $table->string('contingent_beneficiary')->nullable();
            $table->string('contingent_beneficiary_dob')->nullable();
            $table->string('spouse_settlor_id')->nullable();
            $table->string('relationship_type')->nullable();
            $table->text('relative_settlor')->nullable();
            $table->string('gift_amount')->nullable();
            $table->string('allocationMethod')->nullable();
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
        Schema::dropIfExists('who_get_insurance_gift_receivers');
    }
};
