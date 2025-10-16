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
        Schema::create('booking_details', function (Blueprint $table) {
            $table->id();
            $table->string('trip_start_date')->nullable();
            $table->string('trip_end_date')->nullable();
            $table->string('first_contact_date')->nullable();
            $table->string('trip_confirmation_date')->nullable();
            $table->string('list_of_itinerary')->nullable();
            $table->unsignedBigInteger('how_know_about_us_id')->nullable();
            $table->unsignedBigInteger('staff_member_id')->nullable();
            $table->enum('want_stats_page', ['Yes', 'No'])->nullable();
            $table->string('customers_notes')->nullable();
            $table->enum('status', ['Active', 'In-active'])->default('Active')->nullable();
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
        Schema::dropIfExists('booking_details');
    }
};
