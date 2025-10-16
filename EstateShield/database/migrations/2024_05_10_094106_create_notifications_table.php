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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id')->comment('fk of users table');
            $table->bigInteger('sender_id')->unsigned()->nullable();
            $table->bigInteger('receiver_id')->unsigned()->nullable();
            $table->string('heading')->nullable();
            $table->text('message')->nullable();
            $table->unsignedBigInteger('notificationable_id')->nullable();
            $table->string('notificationable_type')->nullable();
            $table->string('is_read')->default(0)->comment('0:not read, 1 read ');
            $table->string('channel_name')->nullable();
            $table->string('event_name')->nullable();
            $table->string('stage')->nullable();
            $table->timestamps();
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
        Schema::dropIfExists('notifications');
    }
};
