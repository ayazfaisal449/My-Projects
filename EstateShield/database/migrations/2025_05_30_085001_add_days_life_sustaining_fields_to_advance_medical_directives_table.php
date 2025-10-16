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
        Schema::table('advance_medical_directives', function (Blueprint $table) {
         $table->string('days_life_sustaining_measure')->nullable()->after('directives_life_sustaining_measure');
            $table->string('days_life_sustaining_measure2')->nullable()->after('days_life_sustaining_measure');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('advance_medical_directives', function (Blueprint $table) {
        $table->dropColumn(['days_life_sustaining_measure', 'days_life_sustaining_measure2']);

        });
    }
};
