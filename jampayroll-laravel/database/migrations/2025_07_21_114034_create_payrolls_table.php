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
        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('user_id')->nullable(true); // Who processed it?
            $table->date('start_date');
            $table->date('end_date');
            $table->date('check_date');
            // $table->enum('pay_period', ['weekly', 'bi-weekly', 'semi-monthly', 'monthly', 'annually']);
            $table->string('status')->default('pending');
            $table->enum('type',['offcycle','default'])->default('default');
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();  
            $table->timestamps();         
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payrolls');
    }
};
