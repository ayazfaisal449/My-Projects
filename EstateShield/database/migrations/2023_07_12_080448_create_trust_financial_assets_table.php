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
        Schema::create('trust_financial_assets', function (Blueprint $table) {
            $table->id();
            $table->text('financial_unique_id')->nullable();
            $table->string('financial_institute_name')->nullable();
            $table->string('financial_account_type')->nullable();
            $table->string('financial_account_number')->nullable();
            $table->string('financial_account_beneficiary')->nullable();
            $table->string('asset_finance_estimated')->default(0);
            $table->string('financial_asset_type')->nullable()->comment('1:trust asset ,2:non-arust asset');;
            $table->string('assets_finance_probate')->default(1)->comment('1:yes ,0:no');;
            $table->string('financial_entity_owns')->nullable();
            $table->text('finance_assets_terms_conditions')->nullable();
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
        Schema::dropIfExists('trust_financial_assets');
    }
};
