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
        Schema::create('team_healthcare_agents', function (Blueprint $table) {
            $table->id();
            $table->string('healthcare_agent_name')->nullable();
            $table->string('healthcare_agent_address')->nullable();
            $table->string('healthcare_agent_telephone')->nullable();
            $table->string('healthcare_agent_mobile')->nullable();
            $table->string('healthcare_agent_objectivity')->nullable();
            $table->string('healthcare_agent_carry_wishes')->nullable();
            $table->string('healthcare_agent_conflict_interest')->nullable();
            $table->string('healthcare_agent_well_being')->nullable();
            $table->string('healthcare_agent_trustworthiness')->nullable();
            $table->string('healthcare_agent_other')->nullable();
            $table->string('healthcare_agent_rolemodel')->nullable();
            $table->string('healthcare_agent_avg')->nullable();
            $table->string('healthcare_agent_backup')->nullable();;
            $table->string('healthcare_agent_rank')->nullable();
            $table->text('healthcare_terms_conditions')->nullable();
            $table->text('healthcare_additional_criteria')->nullable();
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
        Schema::dropIfExists('team_healthcare_agents');
    }
};
