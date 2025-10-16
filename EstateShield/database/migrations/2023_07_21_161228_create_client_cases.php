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
        Schema::create('client_cases', function (Blueprint $table) {
            $table->id();
            $table->string('case_number')->nullable();
            $table->string('case_name')->nullable();
            $table->string('close_date')->nullable();
            $table->integer('case_type_id');
            $table->integer('manager_id');
            $table->integer('advisor_id');
            $table->integer('attorney_id');
            $table->integer('added_by');
            $table->integer('client_id');
            $table->string('case_stage')->default('1')->comment('1:Data Gathering,2:Financial Review,3: Legal Review,4: Pending Client Action(s),5:Documents Drafted,6:Sent For Approval,7:approved,8:Documents Signed');
            $table->string('status')->default('0')->comment('0:pending,1 completed');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('client_cases');
    }
};
