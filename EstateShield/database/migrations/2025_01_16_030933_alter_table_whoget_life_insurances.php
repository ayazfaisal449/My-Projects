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
        Schema::table('whoget_life_insurances', function (Blueprint $table) {
            $table->string('insurance_allocation_method')->after('insurance_terms_conditions')->nullable();
            $table->text('insurance_trustee_discretion')->after('insurance_allocation_method')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('whoget_life_insurances', function (Blueprint $table) {
            $table->dropColumn('insurance_allocation_method');
            $table->dropColumn('insurance_trustee_discretion');
        });
    }
};
