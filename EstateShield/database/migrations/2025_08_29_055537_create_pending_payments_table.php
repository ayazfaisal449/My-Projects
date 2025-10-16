<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePendingPaymentsTable extends Migration
{
    public function up()
    {
        Schema::create('pending_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('plan_id');
            $table->decimal('amount', 10, 2);
            $table->string('package_type');
            $table->boolean('is_plan_change')->default(false);
            $table->string('token')->unique();
            $table->string('transaction_id')->nullable();
            $table->string('order_id')->nullable();
            $table->string('status')->default('pending');
            $table->text('response_data')->nullable();
            $table->text('error_response')->nullable();
            $table->timestamp('captured_at')->nullable();
            $table->dateTime('expires_at'); // Changed from timestamp to datetime
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index('token');
            $table->index('expires_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('pending_payments');
    }
}
