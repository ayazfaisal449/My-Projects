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
        Schema::table('booking_hotel_rooms', function (Blueprint $table) {
            $table->decimal('base_price', 10, 2)->nullable()->after('is_custom');
            $table->decimal('extra_charges', 10, 2)->nullable()->after('base_price');
            $table->decimal('special_discount', 10, 2)->nullable()->after('extra_charges');
            $table->decimal('total_price', 10, 2)->nullable()->after('special_discount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('booking_hotel_rooms', function (Blueprint $table) {
            $table->dropColumn(['base_price', 'extra_charges', 'special_discount', 'total_price']);
        });
    }
};
