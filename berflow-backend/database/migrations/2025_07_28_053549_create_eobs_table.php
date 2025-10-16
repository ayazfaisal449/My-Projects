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
        Schema::create('eobs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('hospital_id')->nullable();
            $table->unsignedBigInteger('doctor_id')->nullable();
            $table->unsignedBigInteger('patient_id');
            $table->string('patient_name');
            $table->string('eob_file_name');
            $table->string('eob_file_path');
            $table->string('eob_file_size')->nullable();
            $table->string('eob_file_type')->nullable();
            $table->date('eob_date');
            $table->text('description')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->unsignedBigInteger('added_by')->nullable();
            $table->timestamps();

            // Indexes
            $table->index(['hospital_id', 'patient_id', 'doctor_id']);
            $table->index('eob_date');
            $table->index('status');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('eobs');
    }
};
