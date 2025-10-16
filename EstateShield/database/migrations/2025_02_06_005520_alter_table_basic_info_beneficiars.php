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
        Schema::table('basic_info_beneficiars', function (Blueprint $table) {
            $table->enum('beneficiary_type', ['general', 'specific'])->after('type')->default('general');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('basic_info_beneficiars', function (Blueprint $table) {
            $table->dropColumn('beneficiary_type');
        });
    }
};
