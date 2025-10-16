<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add foreign key constraints after all tables are created
        Schema::table('users', function (Blueprint $table) {
            $table->foreign('added_by')->references('id')->on('users')->nullOnDelete();
        });

        Schema::table('sport_types', function (Blueprint $table) {
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
        });

        Schema::table('boost_plans', function (Blueprint $table) {
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
        });

        Schema::table('events', function (Blueprint $table) {
            $table->foreign('team_id')->references('id')->on('teams')->nullOnDelete();
        });

        Schema::table('event_participants', function (Blueprint $table) {
            $table->foreign('event_id')->references('id')->on('events')->cascadeOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('invited_by')->references('id')->on('users')->nullOnDelete();
        });

        Schema::table('event_boosts', function (Blueprint $table) {
            $table->foreign('event_id')->references('id')->on('events')->cascadeOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('boost_plan_id')->references('id')->on('boost_plans')->cascadeOnDelete();
        });

        Schema::table('event_ratings', function (Blueprint $table) {
            $table->foreign('event_id')->references('id')->on('events')->cascadeOnDelete();
            $table->foreign('rater_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('rated_user_id')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::table('event_team_invitations', function (Blueprint $table) {
            $table->foreign('event_id')->references('id')->on('events')->cascadeOnDelete();
            $table->foreign('team_id')->references('id')->on('teams')->cascadeOnDelete();
            $table->foreign('invited_by')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::table('event_user_invitations', function (Blueprint $table) {
            $table->foreign('event_id')->references('id')->on('events')->cascadeOnDelete();
            $table->foreign('invited_user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('invited_by')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::table('team_members', function (Blueprint $table) {
            $table->foreign('team_id')->references('id')->on('teams')->cascadeOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('invited_by')->references('id')->on('users')->nullOnDelete();
        });

        Schema::table('team_internal_event_participants', function (Blueprint $table) {
            $table->foreign('team_internal_event_id')->references('id')->on('team_internal_events')->cascadeOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::table('matches', function (Blueprint $table) {
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
        });

        Schema::table('team_internal_events', function (Blueprint $table) {
            $table->foreign('created_by')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::table('conversations', function (Blueprint $table) {
            $table->foreign('created_by')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::table('reports', function (Blueprint $table) {
            $table->foreign('reporter_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('resolved_by')->references('id')->on('users')->nullOnDelete();
        });

        Schema::table('boost_subscriptions', function (Blueprint $table) {
            $table->foreignId('payment_id')->nullable()->constrained()->nullOnDelete();
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('boost_subscription_id')->nullable()->constrained()->nullOnDelete();
        });

        Schema::table('event_boosts', function (Blueprint $table) {
            $table->foreignId('boost_subscription_id')->nullable()->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        // Remove foreign key constraints
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['added_by']);
        });

        Schema::table('sport_types', function (Blueprint $table) {
            $table->dropForeign(['created_by']);
        });

        Schema::table('boost_plans', function (Blueprint $table) {
            $table->dropForeign(['created_by']);
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropForeign(['team_id']);
        });

        Schema::table('event_participants', function (Blueprint $table) {
            $table->dropForeign(['event_id']);
            $table->dropForeign(['user_id']);
            $table->dropForeign(['invited_by']);
        });

        Schema::table('event_boosts', function (Blueprint $table) {
            $table->dropForeign(['event_id']);
            $table->dropForeign(['user_id']);
            $table->dropForeign(['boost_plan_id']);
        });

        Schema::table('event_ratings', function (Blueprint $table) {
            $table->dropForeign(['event_id']);
            $table->dropForeign(['rater_id']);
            $table->dropForeign(['rated_user_id']);
        });

        Schema::table('event_team_invitations', function (Blueprint $table) {
            $table->dropForeign(['event_id']);
            $table->dropForeign(['team_id']);
            $table->dropForeign(['invited_by']);
        });

        Schema::table('event_user_invitations', function (Blueprint $table) {
            $table->dropForeign(['event_id']);
            $table->dropForeign(['invited_user_id']);
            $table->dropForeign(['invited_by']);
        });

        Schema::table('team_members', function (Blueprint $table) {
            $table->dropForeign(['team_id']);
            $table->dropForeign(['user_id']);
            $table->dropForeign(['invited_by']);
        });

        Schema::table('team_internal_event_participants', function (Blueprint $table) {
            $table->dropForeign(['team_internal_event_id']);
            $table->dropForeign(['user_id']);
        });

        Schema::table('matches', function (Blueprint $table) {
            $table->dropForeign(['created_by']);
        });

        Schema::table('team_internal_events', function (Blueprint $table) {
            $table->dropForeign(['created_by']);
        });

        Schema::table('conversations', function (Blueprint $table) {
            $table->dropForeign(['created_by']);
        });

        Schema::table('reports', function (Blueprint $table) {
            $table->dropForeign(['reporter_id']);
            $table->dropForeign(['resolved_by']);
        });

        Schema::table('boost_subscriptions', function (Blueprint $table) {
            $table->dropForeign(['payment_id']);
            $table->dropColumn('payment_id');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['boost_subscription_id']);
            $table->dropColumn('boost_subscription_id');
        });

        Schema::table('event_boosts', function (Blueprint $table) {
            $table->dropForeign(['boost_subscription_id']);
            $table->dropColumn('boost_subscription_id');
        });
    }
};
