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
        Schema::create('employee_leave_balances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('leave_type_id');
            $table->year('year');
            $table->decimal('yearly_total', 8, 2)->default(0);
            $table->date('last_accrual_date')->nullable();
            $table->decimal('accrued', 8, 2)->default(0);
            $table->decimal('used', 8, 2)->default(0);
            $table->decimal('reserved', 8, 2)->default(0);
            $table->decimal('rollover', 8, 2)->default(0);
            $table->decimal('lost', 8, 2)->default(0);
            $table->decimal('adjusted', 8, 2)->default(0);
            $table->decimal('borrowed_last_year', 8, 2)->default(0);
            $table->decimal('pending_approval', 8, 2)->default(0);
            $table->boolean('has_accrued_after_probation')->default(false);
            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('leave_type_id')->references('id')->on('leave_types')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_leave_balances');
    }
};
