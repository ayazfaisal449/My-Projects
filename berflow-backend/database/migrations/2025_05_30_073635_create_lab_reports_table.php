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
        Schema::create('lab_reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('appointment_id')->nullable();
            $table->unsignedBigInteger('appointment_lab_test_id')->nullable();
            $table->unsignedBigInteger('lab_id')->nullable();
            $table->string('test_name')->nullable();
            $table->string('type')->nullable();
            $table->string('report_date')->nullable();
            $table->string('shared_date')->nullable();
            $table->string('bill')->nullable();
            $table->string('report')->nullable();
            $table->enum('status', ['Completed', 'Pending'])->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lab_reports');
    }
};
