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
        Schema::create('team_executors', function (Blueprint $table) {
            $table->id();
            $table->string('executor_name')->nullable();
            $table->string('sattlor_id')->nullable();
            $table->string('executor_address')->nullable();
            $table->string('executor_health_availability')->nullable();
            $table->string('executor_schedule')->nullable();
            $table->string('executor_location')->nullable();
            $table->string('executor_objectivity')->nullable();
            $table->string('executor_my_heart')->nullable();
            $table->string('executor_experties')->nullable();
            $table->string('executor_decision_making')->nullable();
            $table->string('executor_avg')->nullable();
            $table->string('executor_backup')->nullable();
            $table->string('executor_rank')->nullable();
            $table->text('executor_terms_conditions')->nullable();
            $table->text('executor_additional_criteria')->nullable();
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
        Schema::dropIfExists('team_executors');
    }
};
