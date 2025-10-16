<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('hotels', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('payment_method_id')->nullable();
            $table->string('name')->nullable();
            $table->string('emails')->nullable();
            $table->string('contact_no')->nullable();
            $table->string('hotel_website')->nullable();
            $table->string('image')->nullable();
            $table->unsignedBigInteger('city_id')->nullable();
            $table->unsignedBigInteger('state_id')->nullable();
            $table->string('address')->nullable();
            $table->string('check_in_time')->nullable();
            $table->string('check_out_time')->nullable();
            $table->text('notes')->nullable();
            $table->string('add_ons')->nullable();
            $table->json('payment')->nullable();
            $table->enum('allow_access', ['Yes', 'No'])->nullable();
            $table->enum('status', ['Active', 'In-active'])->default('Active');
            $table->string('pix_code')->nullable();
            $table->string('account_detail')->nullable();
            $table->unsignedBigInteger('added_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hotels');
    }
};
