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
        Schema::create('employee_deductions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');

            $table->string('deducation_name')->nullable();
            $table->string('amount')->nullable();
            $table->string('amount_currency')->nullable();
            $table->string('threshold')->nullable();
            $table->string('threshold_currency')->nullable();
            $table->string('frequency')->nullable();
            $table->string('start_date')->nullable();
            $table->string('end_date')->nullable();
            $table->enum('deduction_type', ['Pre-Tax', 'Post-Tax'])->default('Pre-Tax');
            $table->string('status')->default('1')->nullable();

            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            $table->timestamps(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_deductions');
    }
};
