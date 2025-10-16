<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('doctor_charges', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('doctor_id')->nullable();
            $table->unsignedBigInteger('doctor_service_id')->nullable(); //Optional
            $table->string('audio_call_appointment')->nullable();
            $table->enum('status_audio_call_appointment', ['Yes', 'No'])->nullable();
            $table->string('video_call_appointment')->nullable();
            $table->enum('status_video_call_appointment', ['Yes', 'No'])->nullable();
            $table->string('physical_appointment')->nullable();
            $table->enum('status_physical_appointment', ['Yes', 'No'])->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctor_charges');
    }
};
