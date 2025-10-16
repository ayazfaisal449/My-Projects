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
            $table->integer('is_approval_send')->after('reject_reason')->default(0)->comment('0:pending,1:send');
            $table->integer('is_client_approved')->after('is_approval_send')->default(0)->comment('0:no,1:yes,2:reject');
            $table->text('client_reject_reason')->after('is_client_approved')->nullable();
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
            $table->dropColumn('is_send_approval');
            $table->dropColumn('is_client_approved');
            $table->dropColumn('client_reject_reason');
        });
    }
};
