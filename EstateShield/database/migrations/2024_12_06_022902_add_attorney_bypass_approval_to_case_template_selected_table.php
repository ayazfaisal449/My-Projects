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
        Schema::table('case_template_selected', function (Blueprint $table) {
            $table->string('attorney_bypass_approval')->after('send_approval_comment')->default(0)->comment('0:no,1:yes bypass');;
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('case_template_selected', function (Blueprint $table) {
            $table->dropColumn('attorney_bypass_approval');
        });
    }
};
