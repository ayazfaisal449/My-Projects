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
        Schema::create('whoget_financial_assets', function (Blueprint $table) {
            $table->id();
            $table->string('financial_institute_id')->nullable()->comment('fk of trust_financial_assets table');;
            $table->string('financial_assets_receiver')->nullable();
            $table->string('financial_contigent_beneficiary')->nullable();
            $table->string('financial_gift_percentage')->nullable();
            $table->text('financial_terms_conditions')->nullable();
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
        Schema::dropIfExists('whoget_financial_assets');
    }
};
