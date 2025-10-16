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
        Schema::table('tasks', function (Blueprint $table) {
            $table->integer('task_stage')->after('status')->default(1)->comment('1:Data Gathering,2:Financial Review,3: Legal Review,4: Pending Client Action(s),5:Documents Drafted,6:Sent For Approval,7:approved,8:Documents Signed');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn('task_stage');
        });
    }
};
