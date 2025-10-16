<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users'); // Each company is linked to a unique user
            $table->string('company_name');
            $table->string('rep_name')->nullable(true);
            $table->string('company_trn');
            $table->string('company_nis');
            $table->string('company_phone');
            $table->string('company_address');
            $table->string('company_city');
            $table->string('company_post_office');
            $table->string('company_parish');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('companies');
    }
};
