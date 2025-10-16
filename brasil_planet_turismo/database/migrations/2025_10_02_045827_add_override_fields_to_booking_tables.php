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
        // Add override field to booking_hotels table
        Schema::table('booking_hotels', function (Blueprint $table) {
            $table->boolean('override_rooming_list')->default(false)->after('special_discount_comments');
        });

        // Add custom room flag to booking_hotel_rooms table
        Schema::table('booking_hotel_rooms', function (Blueprint $table) {
            $table->boolean('is_custom')->default(false)->after('room_type_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('booking_hotels', function (Blueprint $table) {
            $table->dropColumn('override_rooming_list');
        });

        Schema::table('booking_hotel_rooms', function (Blueprint $table) {
            $table->dropColumn('is_custom');
        });
    }
};