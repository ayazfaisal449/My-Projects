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
        Schema::create('onboarding_basic_information', function (Blueprint $table) {
            $table->id();
            $table->string('trust_name');
            // $table->string('special_needs')->default(true);
            // $table->string('minor')->default(true);
            $table->string('user_id');
            $table->tinyInteger('status')->default(1)->comment('1:active ,0:de-active');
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
        Schema::dropIfExists('onboarding_basic_information');
    }
};
