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
        Schema::create('booking_email_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_id');
            $table->string('type'); // 'hotel' or 'service'
            $table->unsignedBigInteger('item_id'); // hotel_id or service_id
            $table->json('selected_items'); // selected rooms/periods/services
            $table->string('status')->default('pending'); // pending, sent, failed
            $table->text('email_content')->nullable(); // email content sent
            $table->string('recipient_email')->nullable(); // recipient email address
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
            
            $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('cascade');
            $table->index(['booking_id', 'type', 'item_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_email_requests');
    }
};