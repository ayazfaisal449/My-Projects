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
        Schema::create('whoget_auto_mobiles', function (Blueprint $table) {
            $table->id();
            $table->string('automobile_asset_name')->nullable();
            $table->string('automobile_owner')->nullable()->comment('1:for settlor 1, 2:for settlor 2');;
            $table->string('automobile_asset_receiver')->nullable();
            $table->string('automobile_asset_contingent_beneficiary')->nullable();
            $table->string('automobile_asset_gift_percentage')->nullable();
            $table->text('automobile_terms_conditions')->nullable();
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
        Schema::dropIfExists('whoget_auto_mobiles');
    }
};
