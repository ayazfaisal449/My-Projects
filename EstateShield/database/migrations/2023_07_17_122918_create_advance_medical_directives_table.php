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
        Schema::create('advance_medical_directives', function (Blueprint $table) {
            $table->id();
            $table->string('directives_life_sustaining_measure')->nullable();
            $table->string('directives_resuscitation')->nullable();
            $table->string('organ_donation')->nullable();
            $table->string('donate_orgin_name')->nullable();
            $table->string('donate_orgin_purpose')->nullable();
            $table->string('directives_conflicts')->nullable();
            $table->string('release_agent_liability')->nullable();
            $table->string('directives_autopsy')->nullable();
            $table->string('Disposition_burial')->nullable();
            $table->string('Disposition_cremation')->nullable();
            $table->string('Disposition_mausolem')->nullable();;
            $table->string('funeral_arrangements_person')->nullable();
            $table->string('arrangements_person_telephone')->nullable();
            $table->string('arrangements_person_address')->nullable();
            $table->string('funeral_service_name')->nullable();
            $table->string('funeral_service_address')->nullable();
            $table->string('pallbearers_name')->nullable();
            $table->string('funeral_speaker')->nullable();
            $table->string('requested_readings')->nullable();
            $table->string('favorite_music')->nullable();
            $table->string('burial_wardrobe')->nullable();
            $table->string('directives_additional_througts')->nullable();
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
        Schema::dropIfExists('advance_medical_directives');
    }
};
