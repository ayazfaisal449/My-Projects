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
        Schema::table('basic_info_creators', function (Blueprint $table) {
            $table->string('spouse_dob')->after('spouse_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('basic_info_creators', function (Blueprint $table) {
            $table->dropColumn('spouse_dob');
        });
    }
};
