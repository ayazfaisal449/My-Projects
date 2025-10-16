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
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('patient_id')->nullable();
            $table->unsignedBigInteger('hospital_id')->nullable();
            $table->unsignedBigInteger('doctor_id')->nullable();
            $table->unsignedBigInteger('specialty_id')->nullable();
            $table->string('date')->nullable();
            $table->string('time')->nullable();
            $table->text('symptoms_and_condition')->nullable();
            $table->enum('type', ['Physical', 'Video Call', 'Audio Call'])->nullable();
            $table->enum('status', ['Pending', 'In-progress', 'Start', 'Completed', 'Cancelled'])->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
