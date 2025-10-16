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
        Schema::create('spacial_considerations', function (Blueprint $table) {
            $table->id();
            $table->string('special_needs')->nullable();
            $table->string('certain_assets')->nullable();
            $table->string('children_from')->nullable();
            $table->string('business_owner')->nullable();
            $table->string('domestic_partnership')->nullable();
            $table->string('special_circumstances')->nullable();
            $table->string('special_circumstances_explain')->nullable();
            $table->string('foreign_citizen')->nullable();
            $table->string('beneficiaries')->nullable();
            $table->string('lack_financial')->nullable();;
            $table->string('charitable')->nullable();
            $table->string('particularly_concerned')->nullable();
            $table->string('significant_assets')->nullable();
            $table->string('special_love_arrangement')->nullable();
            $table->string('joint_business')->nullable();
            $table->string('assets_outside')->nullable();
            $table->text('outside_asset_name')->nullable();
            $table->string('grandchildren_inheritance')->nullable();
            $table->string('same_sex')->nullable();
            $table->string('surrogacy_adoption')->nullable();
            $table->string('arrangements_for_pets')->nullable();
            $table->string('polyamorous_family')->nullable();
            $table->string('relationships_certain_family')->nullable();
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
        Schema::dropIfExists('spacial_considerations');
    }
};
