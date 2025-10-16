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
        Schema::create('employee_company_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('department_id');
            $table->unsignedBigInteger('shift_id');
            $table->unsignedBigInteger('location_id');
            $table->unsignedBigInteger('job_carrer_id'); 

            $table->string('emp_id');
            $table->date('hire_date');
            $table->enum('report_to', ['manager','hr_manager'])->default('hr_manager');
            $table->enum('status',['active','inactive'])->default('active');
            $table->string('per_day')->nullable();
            $table->string('per_week')->nullable();
            $table->boolean('is_contractor')->default(false);

            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('department_id')->references('id')->on('departments')->onDelete('cascade');
            $table->foreign('shift_id')->references('id')->on('shifts')->onDelete('cascade');
            $table->foreign('location_id')->references('id')->on('locations')->onDelete('cascade');
            $table->foreign('job_carrer_id')->references('id')->on('job_carrers')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_company_details');
    }
};
