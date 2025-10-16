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
        Schema::create('deducations', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('company_id')->nullable();
            $table->unsignedBigInteger('created_by');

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

            $table->timestamps();

            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deducations');
    }
};
