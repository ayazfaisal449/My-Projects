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
        Schema::create('booking_services', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('trip_id')->nullable();
            $table->unsignedBigInteger('booking_id')->nullable();
            $table->string('service_start_date')->nullable();
            $table->string('number_of_person')->nullable();
            $table->string('destination')->nullable();
            $table->json('participants')->nullable();
            $table->unsignedBigInteger('services_id')->nullable();
            $table->string('service_time')->nullable();
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->string('price')->nullable();
            $table->string('extra_charges')->nullable();
            $table->string('special_discount')->nullable();
            $table->string('extra_charges_comments')->nullable();
            $table->string('special_discount_comments')->nullable();
            $table
                ->enum('status', ['Not Confirmed', 'Waiting for Confirmation of Change', 'Confirmed by Email', 'Confirmed by WhatsApp'])
                ->default('Not Confirmed')
                ->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_services');
    }
};
