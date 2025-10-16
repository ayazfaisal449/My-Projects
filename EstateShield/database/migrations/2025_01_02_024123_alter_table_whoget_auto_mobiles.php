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
        Schema::table('whoget_auto_mobiles', function (Blueprint $table) {
            $table->string('vehicle_identification_number')->after('automobile_asset_name')->nullable();
            $table->string('vehicle_location')->after('vehicle_identification_number')->nullable();
            $table->string('vehicle_Serial_number')->after('vehicle_location')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('whoget_auto_mobiles', function (Blueprint $table) {
            $table->dropColumn('vehicle_identification_number');
            $table->dropColumn('vehicle_location');
            $table->dropColumn('vehicle_Serial_number');
        });
    }
};
