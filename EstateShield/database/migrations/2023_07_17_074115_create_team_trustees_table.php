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
        Schema::create('team_trustees', function (Blueprint $table) {
            $table->id();
            $table->string('trusrtee_name')->nullable();
            $table->string('trusrtee_address')->nullable();
            $table->string('trusrtee_responsibility')->nullable();
            $table->string('trusrtee_financial_intelligence')->nullable();
            $table->string('trusrtee_professional_expertise')->nullable();
            $table->string('trusrtee_future_availability')->nullable();
            $table->string('trusrtee_family_conflict')->nullable();
            $table->string('trusrtee_cost')->nullable();
            $table->string('financial_standing')->nullable();
            $table->string('trusrtee_avg')->nullable();
            $table->string('trusrtee_backup')->nullable();
            $table->string('trusrtee_rank')->nullable();
            $table->text('trusrtee_terms_conditions')->nullable();
            $table->text('trusrtee_additional_criteria')->nullable();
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
        Schema::dropIfExists('team_trustees');
    }
};
