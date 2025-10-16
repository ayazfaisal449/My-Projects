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
        // Add 'Review by Agent' status to orders table
        DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM(
            'Pending',
            'Started',
            'Signs Picked Up From Agent',
            'Signs Placed For Open House',
            'Review by Agent',
            'Approved By Agent',
            'Signs Dropped Off To Agent',
            'Completed',
            'Cancelled'
        ) DEFAULT 'Pending'");

        // Add 'Review by Agent' status to order_requests table
        DB::statement("ALTER TABLE order_requests MODIFY COLUMN status ENUM(
            'Pending',
            'Started',
            'Signs Picked Up From Agent',
            'Signs Placed For Open House',
            'Review by Agent',
            'Approved By Agent',
            'Signs Dropped Off To Agent',
            'Completed',
            'Cancelled'
        ) DEFAULT 'Pending'");

        // Add review-specific fields to orders table
        Schema::table('orders', function (Blueprint $table) {
            $table->text('review_feedback')->nullable()->after('cancelled_at');
            $table->timestamp('review_rejected_at')->nullable()->after('review_feedback');
            $table->unsignedBigInteger('reviewed_by')->nullable()->after('review_rejected_at');
            $table->integer('rejection_count')->default(0)->after('reviewed_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove review-specific fields
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['review_feedback', 'review_rejected_at', 'reviewed_by', 'rejection_count']);
        });

        // Revert status ENUMs to original values
        DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM(
            'Pending',
            'Started',
            'Signs Picked Up From Agent',
            'Signs Placed For Open House',
            'Approved By Agent',
            'Signs Dropped Off To Agent',
            'Completed',
            'Cancelled'
        ) DEFAULT 'Pending'");

        DB::statement("ALTER TABLE order_requests MODIFY COLUMN status ENUM(
            'Pending',
            'Started',
            'Signs Picked Up From Agent',
            'Signs Placed For Open House',
            'Approved By Agent',
            'Signs Dropped Off To Agent',
            'Completed',
            'Cancelled'
        ) DEFAULT 'Pending'");
    }
};