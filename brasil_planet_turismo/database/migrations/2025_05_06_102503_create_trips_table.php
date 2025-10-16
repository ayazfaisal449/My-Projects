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
        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            $table->string('trip_name')->nullable();
            $table->string('no_of_persons')->nullable();
            $table->date('trip_start_date')->nullable();
            $table->date('trip_end_date')->nullable();
            $table->date('first_contact_date')->nullable();
            $table->date('trip_confirmation_date')->nullable();
            $table->json('itinerary_id')->nullable();
            $table
                ->enum('stats', ['No', 'Yes'])
                ->default('No')
                ->nullable();
            $table->text('notes')->nullable();
            $table->text('customer_notes')->nullable();
            $table->unsignedBigInteger('staff_member_id')->nullable();
            $table->unsignedBigInteger('how_know_about_us_id')->nullable();
            $table
                ->enum('status', ['Draft', 'Confirmed', 'Not Confirmed', 'Cancelled'])
                ->default('Draft')
                ->nullable();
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
        Schema::dropIfExists('trips');
    }
};
