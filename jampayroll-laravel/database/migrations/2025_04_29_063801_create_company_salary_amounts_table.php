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
        Schema::create('company_salary_amounts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_salary_id');
            $table->decimal('gross_income', 10, 2);
            $table->string('pay_type');
            $table->string('deduction_name');
            $table->string('tax_name');
            $table->decimal('deduction_amount', 10, 2);
            $table->decimal('tax_amount', 10, 2);
            $table->decimal('net_income', 10, 2);
            $table->enum('status',['paid','unpaid'])->default('unpaid');
            $table->timestamps();
            $table->foreign('company_salary_id')->references('id')->on('company_salaries')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_salary_amounts');
    }
};
