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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('invoice_id');

            $table->decimal('advance_received', 12, 2)->nullable();
            $table->decimal('factoring_fee', 12, 2)->nullable();
            $table->decimal('final_amount', 12, 2)->nullable();

            // Transaction details
            $table->date('payment_date')->nullable();
            $table->string('payment_method')->nullable();
            $table->string('company_name')->nullable();
            $table->date('customer_payment_date')->nullable();
            $table->string('bank_reference_number')->nullable();

            $table->enum('status', ['unpaid', 'partially_paid', 'paid'])->default('unpaid');

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('invoice_id')->references('id')->on('invoices')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
