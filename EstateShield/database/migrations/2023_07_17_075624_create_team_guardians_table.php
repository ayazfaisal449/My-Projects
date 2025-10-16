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
        Schema::create('team_guardians', function (Blueprint $table) {
            $table->id();
            $table->string('guardian_name')->nullable();
            $table->string('guardian_address')->nullable();
            $table->string('guardian_child_love')->nullable();
            $table->string('guardian_lifestyle')->nullable();
            $table->string('guardian_health')->nullable();
            $table->string('guardian_environment')->nullable();
            $table->string('guardian_trustworthiness')->nullable();
            $table->string('guardian_location')->nullable();
            $table->string('guardian_attention')->nullable();
            $table->string('guardian_rolemodel')->nullable();
            $table->string('guardian_love')->nullable();
            $table->string('guardian_avg')->nullable();
            $table->string('guardian_backup')->nullable();
            $table->string('guardian_rank')->nullable();
            $table->text('guardian_terms_conditions')->nullable();
            $table->text('guardian_additional_criteria')->nullable();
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
        Schema::dropIfExists('team_guardians');
    }
};
