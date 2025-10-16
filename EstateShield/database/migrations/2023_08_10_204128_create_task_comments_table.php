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
        Schema::create('task_comments', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('task_id')->nullable();
            $table->bigInteger('case_id')->nullable();
            $table->bigInteger('posted_by');
            $table->bigInteger('document_id')->nullable();
            $table->string('comment_stage')->nullable();
            $table->text('message')->nullable();
            $table->string('status')->default('0')->comment('0:pending, 1:completed')->nullable();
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
        Schema::dropIfExists('task_comments');
    }
};
