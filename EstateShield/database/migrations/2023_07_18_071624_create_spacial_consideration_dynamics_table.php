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
        Schema::create('spacial_consideration_dynamics', function (Blueprint $table) {
            $table->id();
            $table->string('consderation_question')->nullable();
            $table->string('consderation_option')->nullable();
            $table->string('consideration_id')->comment('fk of spacial_considerations table');
            $table->string('user_id')->comment('fk of users table');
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
        Schema::dropIfExists('spacial_consideration_dynamics');
    }
};
