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
        Schema::create('basic_info_creators', function (Blueprint $table) {
            $table->id();
            $table->string('settlor_name');
            $table->string('settlor_dob')->nullable();
            $table->string('settlor_taxID')->nullable();
            $table->string('settlor_email')->nullable();
            $table->string('monthly_income')->nullable();
            $table->string('monthly_retirement_saving')->nullable();
            $table->string('monthly_other_saving')->nullable();
            $table->string('settlor_maritalStatus')->nullable();
            $table->string('spouse_name')->nullable();
            $table->string('basic_info_id')->comment('fk of onboarding_basic_information table');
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
        Schema::dropIfExists('basic_info_creators');
    }
};
