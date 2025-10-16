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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('broker_id');
            $table->string('invoice_no'); // Removed the unique() constraint
            $table->dateTime('due_date');
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone');
            $table->integer('amount');
            $table->string('currency');
            $table->string('note')->nullable();
            $table->enum('status', ['pending', 'approved', 'partially_paid', 'paid', 'rejected', 'requested'])->default('pending');
            $table->timestamps();
            $table->unique(['user_id', 'invoice_no']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
