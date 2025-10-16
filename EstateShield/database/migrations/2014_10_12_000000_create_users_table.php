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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('full_name');
            $table->string('image')->nullable();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('contact')->nullable();
            $table->string('otp')->nullable();
            $table->enum('otp_status',['verified','unverified'])->default('unverified');
            $table->timestamp('otp_expiry_time')->nullable();
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('zip_code')->nullable();
            $table->string('added_by')->nullable();
            $table->string('is_paid')->default('0');
            $table->unsignedBigInteger('package_id')->default(0);
            $table->integer('status')->default('1')->comment('1 for active and 0 for de-active');
            $table->integer('onboarding_completed_steps')->nullable()->comment('1:step 1 complete, 2:2  steps completed,3:3 steps completed,4:4 steps completed, 5:5 steps completed, 6:6 steps completed');
            $table->rememberToken();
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
        Schema::dropIfExists('users');
    }
};
