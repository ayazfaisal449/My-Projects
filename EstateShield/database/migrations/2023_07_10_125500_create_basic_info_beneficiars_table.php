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
        Schema::create('basic_info_beneficiars', function (Blueprint $table) {
            $table->id();
            $table->string('beneficiary_name')->nullable();
            $table->string('beneficiary_dob')->nullable();
            $table->string('beneficiary_taxID')->nullable();
            $table->string('relative_to_settlor')->nullable();
            $table->string('relative_which_settlor')->nullable();
            $table->string('special_needs')->default(true);
            $table->string('minor')->default(true);
            $table->string('type')->default(1)->comment('1:for simple beneficiary,2:Descendant beneficiary');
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
        Schema::dropIfExists('basic_info_beneficiars');
    }
};
