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
        Schema::table('team_healthcare_agents', function (Blueprint $table) {
            $table->integer('sattlor_id')->after('healthcare_agent_name')->nullable()->comment('fk of BasicInfoCreator basic_info_creators');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('team_healthcare_agents', function (Blueprint $table) {
            $table->dropColumn('sattlor_id');
        });
    }
};
