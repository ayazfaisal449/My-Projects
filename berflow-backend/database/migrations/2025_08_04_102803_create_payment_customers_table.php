<?php

// database/migrations/[timestamp]_create_payment_customers_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('payment_customers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('stripe_customer_id')->nullable();
            $table->string('paypal_customer_id')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'stripe_customer_id']);
            $table->unique(['user_id', 'paypal_customer_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('payment_customers');
    }
};
