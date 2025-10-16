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
            $table->integer('is_attroney_approved')->after('status')->after('template_id')->default(0)->comment('0:pending,1:accepted,2:reject');
            $table->text('reject_reason')->after('status')->after('is_attroney_approved')->nullable();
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
            $table->dropColumn('is_attroney_approved');
            $table->dropColumn('reject_reason');
        });
    }
};
