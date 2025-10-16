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
        Schema::create('team_financial_agents', function (Blueprint $table) {
            $table->id();
            $table->string('financial_agent_name')->nullable();
            $table->string('financial_agent_address')->nullable();
            $table->string('financial_agent_availability')->nullable();
            $table->string('financial_agent_schedule')->nullable();
            $table->string('financial_agent_location')->nullable();
            $table->string('financial_agent_decision_making')->nullable();
            $table->string('financial_agent_expertise')->nullable();
            $table->string('financial_agent_trustworthiness')->nullable();
            $table->string('financial_agent_other')->nullable();
            $table->string('financial_agent_rolemodel')->nullable();
            $table->string('financial_agent_avg')->nullable();;
            $table->string('financial_agent_backup')->nullable();
            $table->string('financial_agent_rank')->nullable();
            $table->text('financial_terms_conditions')->nullable();
            $table->text('financial_additional_criteria')->nullable();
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
        Schema::dropIfExists('team_financial_agents');
    }
};
