r<?php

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
        Schema::create('trust_real_estates', function (Blueprint $table) {
            $table->id();
            $table->text('asset_unique_id')->nullable();
            $table->string('asset_realestate_address')->nullable();
            $table->string('realestate_id_number')->nullable();
            $table->string('realestate_property_owned')->nullable();
            $table->string('realestate_entity_owned')->nullable();
            $table->string('realestate_estimated')->default(0)->nullable();
            $table->string('realestate_asset_type')->nullable()->comment('1:trust asset ,2:non-arust asset');
            $table->string('realestate_probate')->default(1)->comment('1:yes ,0:no');;
            $table->text('realestate_terms_conditions')->nullable();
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
        Schema::dropIfExists('trust_real_estates');
    }
};
