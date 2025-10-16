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
        Schema::create('accural_policy_leave_types', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('accural_policy_id');
            $table->unsignedBigInteger('leave_type_id');

            $table->boolean('is_enabled')->nullable(true);
            $table->boolean('auto_approve_requests')->nullable(true);
            $table->boolean('auto_accrual_enabled')->nullable(true);
            $table->string('annual_accrual_amount')->nullable(true);
            $table->enum('annual_accrual_unit',['days','hours'])->nullable(true);
            $table->enum('accrual_start_condition',['start_of_year','start_of_month','end_of_month','mid_month_twice','every_x_months','every_x_weeks','every_x_days','after_probation'])->nullable(true);
            $table->string('accrual_condition_val')->nullable(true);
            $table->boolean('carry_negative_as_borrowed')->nullable(true);

            $table->boolean('is_rollover_allowed')->nullable(true);
            $table->string('rollover_amount')->nullable(true);
            $table->enum('rollover_unit',['days','hours','percent'])->nullable(true);
            $table->boolean('rollover_expiry_enabled')->nullable(true);
            $table->enum('rollover_expiry',['specefic_date','when_year_end'])->nullable(true);
            $table->date('rollover_expiry_date')->nullable(true);

            $table->boolean('has_accrual_cap')->nullable(true);
            $table->string('accrual_cap_amount')->nullable(true);
            $table->enum('accrual_cap_unit',['days','hours'])->nullable(true);

            $table->foreign('accural_policy_id')->references('id')->on('accural_policies')->onDelete('cascade');
            $table->foreign('leave_type_id')->references('id')->on('leave_types')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accural_policy_leave_types');
    }
};
