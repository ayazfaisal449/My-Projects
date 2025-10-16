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
        Schema::create('trip_booking_notes', function (Blueprint $table) {
            $table->id();
            $table->text('booking_notes')->nullable();
            $table->unsignedInteger('booking_id')->nullable();
            $table->unsignedInteger('trip_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trip_booking_notes');
    }
};
