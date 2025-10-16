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
        Schema::create('trust_business_intrests', function (Blueprint $table) {
            $table->id();
            $table->text('business_unique_id')->nullable();
            $table->string('asset_business_name')->nullable();
            $table->string('asset_business_owned')->nullable();
            $table->string('asset_business_ownership')->nullable();
            $table->string('asset_business_estimated')->default(0);
            $table->string('business_asset_type')->nullable()->comment('1:trust asset ,2:non-arust asset');;
            $table->string('assets_business_probate')->default(1)->comment('1:yes ,0:no');
            $table->text('business_assets_terms_conditions')->nullable();
            $table->string('business_entity_owns')->nullable();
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
        Schema::dropIfExists('trust_business_intrests');
    }
};
