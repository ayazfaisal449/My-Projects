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
            $table->integer('mark_complete')->after('client_reject_reason')->default(0)->comment('0:pending,1:completed');
             $table->text('complete_comment')->after('mark_complete')->nullable();
              $table->text('attorney_ligal_comment')->after('is_attroney_approved')->nullable();
               $table->text('send_approval_comment')->after('is_approval_send')->nullable();
               $table->text('client_approved_comment')->after('is_client_approved')->nullable();
            $table->text('mark_reject_reason')->after('mark_complete')->nullable();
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
            //
        });
    }
};
