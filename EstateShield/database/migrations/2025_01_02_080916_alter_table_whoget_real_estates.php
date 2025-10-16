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
        Schema::table('whoget_real_estates', function (Blueprint $table) {
            $table->string('realestate_reveiver_dob')->after('realestate_reveiver_name')->nullable();
            $table->string('realestate_contingent_beneficiary_dob')->after('realestate_contingent_beneficiary')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('whoget_real_estates', function (Blueprint $table) {
            $table->dropColumn('realestate_reveiver_dob');
            $table->dropColumn('realestate_contingent_beneficiary_dob');
        });
    }
};
