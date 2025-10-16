<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('booking_payments', function (Blueprint $table) {
            $table->id();
            $table->date('payment_date')->nullable();
            $table->string('payment_amount_received');
            $table->string('payment_bank_name')->nullable();
            $table->string('payment_account_no')->nullable();
            $table->unsignedBigInteger('booking_id')->nullable();
            $table->enum('status', ['Not Confirmed', 'Confirmed', 'Rejected', 'UpComing'])->default('Not Confirmed')->nullable();
            $table->enum('payment_status', ['Pending', 'Paid'])->default('Pending')->nullable();
            $table->enum('payment_method', ['Bank', 'Direct'])->default('Bank')->nullable();
            $table->enum('is_scheduled', ['Yes', 'No'])->default('No')->nullable();
            $table->date('schedule_date')->nullable();
            $table->unsignedBigInteger('added_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_payments');
    }
};
