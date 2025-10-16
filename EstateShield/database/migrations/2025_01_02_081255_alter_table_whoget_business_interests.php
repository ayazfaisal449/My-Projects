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
        Schema::table('whoget_business_interests', function (Blueprint $table) {
            $table->string('business_receiver_dob')->after('business_receiver_name')->nullable();
            $table->string('business_contingent_beneficiary_dob')->after('business_contingent_beneficiary')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('whoget_business_interests', function (Blueprint $table) {
            $table->dropColumn('business_receiver_dob');
            $table->dropColumn('business_contingent_beneficiary_dob');
        });
    }
};
