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
        Schema::table('trust_real_estates', function (Blueprint $table) {
            $table->string('realestate_ownership_percentage')->after('realestate_estimated')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('trust_real_estates', function (Blueprint $table) {
            $table->dropColumn('realestate_ownership_percentage');
        });
    }
};
