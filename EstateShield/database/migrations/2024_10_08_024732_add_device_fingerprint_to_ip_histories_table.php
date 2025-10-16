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
        Schema::table('ip_histories', function (Blueprint $table) {
            $table->text('device_fingerprint')->after('mac_address')->nullable();
            $table->text('user_agent')->after('device_fingerprint')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ip_histories', function (Blueprint $table) {
            $table->dropColumn('device_fingerprint');
            $table->dropColumn('user_agent');
        });
    }
};
