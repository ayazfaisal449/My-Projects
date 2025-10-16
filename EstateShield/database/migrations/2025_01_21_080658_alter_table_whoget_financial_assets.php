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
        Schema::table('whoget_financial_assets', function (Blueprint $table) {
            $table->string('financial_allocation_method')->after('financial_terms_conditions')->nullable();
            $table->text('financial_trustee_discretion')->after('financial_allocation_method')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('whoget_financial_assets', function (Blueprint $table) {
            $table->dropColumn('financial_allocation_method');
            $table->dropColumn('financial_trustee_discretion');
        });
    }
};
