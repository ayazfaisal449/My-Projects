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
        Schema::create('liabilities', function (Blueprint $table) {
            $table->id();
            $table->string('user_id')->comment('fk of users table');
            $table->string('trust_id')->comment('fk of onboarding_basic_information  table which is trust');
            $table->string('name')->nullable();
            $table->string('address')->nullable();
            $table->string('telephone')->nullable();
            $table->string('account_number')->nullable();
            $table->string('outstanding_balance')->nullable();
            $table->string('monthly_payment')->nullable();
            $table->string('payoff_date')->nullable();
            $table->enum('type', ['mortgages', 'student_loan','vehicle_loan','personal_loan','credit_card','other_liability']);
            $table->text('description')->nullable();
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
        Schema::dropIfExists('liabilities');
    }
};
