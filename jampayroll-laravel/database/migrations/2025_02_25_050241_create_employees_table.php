<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('policy_id')->nullable();

            $table->string('trn',100);
            $table->string('nis_id',100);
            $table->string('first_name',100);
            $table->string('last_name',100);
            $table->date('dob');
            $table->string('mobile');
            $table->string('email')->unique();
            $table->enum('gender',['male','female']);
            $table->enum('martial_status',['single','married','divorced'])->default('single');
            $table->string('nationality')->nullable();
            $table->string('comment')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('policy_id')->references('id')->on('accural_policies')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
