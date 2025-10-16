<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClientsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create("clients", function (Blueprint $table) {
            $table->id();
            $table->string("first_name");
            $table->string("last_name");
            $table->string("email")->unique();
            $table->string("contact")->nullable();
            $table->string("city");
            $table->string("state")->nullable();
            $table->string("country");
            $table->string("address")->nullable();
            $table->string("password");
            $table->integer("department_id");
            $table->integer("rank_id")->nullable();
            $table->integer("status")->default(1); //1=active
            $table->integer("type"); //1=paid 2=promotional
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists("clients");
    }
}
