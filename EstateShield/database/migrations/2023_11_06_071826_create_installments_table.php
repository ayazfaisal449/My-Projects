<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('installments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('system_sub_id');
            $table->string('payment_schedule_date')->nullable();
            $table->string('payment_month')->nullable();
            $table->string('installment_type')->nullable();
            $table->string('stripe_cus_id')->nullable();
            $table->string('stripe_sub_id')->nullable();
            $table->string('stripe_amount_total')->nullable();
            $table->string('stripe_inv_id')->nullable();
            $table->string('stripe_payment_status')->nullable();
            $table->timestamp('stripe_created_date')->nullable();
            $table->timestamp('stripe_expired_date')->nullable();
            $table->timestamp('last_installment_date')->nullable();
            $table->string('payment_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('installments');
    }
};
