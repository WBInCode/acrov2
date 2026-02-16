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
        Schema::table('users', function (Blueprint $table) {
            $table->index('role');
            $table->index('is_active');
        });

        Schema::table('training_sessions', function (Blueprint $table) {
            $table->index('start_time');
            $table->index('status');
            // Composite index for dashboard queries
            $table->index(['group_id', 'start_time', 'status']);
        });

        Schema::table('enrollments', function (Blueprint $table) {
            $table->index('is_active');
            // Composite index for fetching user's active enrollments
            $table->index(['user_id', 'is_active']);
            $table->index(['group_id', 'is_active']);
        });

        Schema::table('messages', function (Blueprint $table) {
            $table->index('created_at');
            $table->index(['recipient_id', 'created_at']);
            $table->index(['sender_id', 'created_at']);
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropIndex(['is_active']);
        });

        Schema::table('training_sessions', function (Blueprint $table) {
            $table->dropIndex(['start_time']);
            $table->dropIndex(['status']);
            $table->dropIndex(['group_id', 'start_time', 'status']);
        });

        Schema::table('enrollments', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
            $table->dropIndex(['user_id', 'is_active']);
            $table->dropIndex(['group_id', 'is_active']);
        });

        Schema::table('messages', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
            $table->dropIndex(['recipient_id', 'created_at']);
            $table->dropIndex(['sender_id', 'created_at']);
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->dropIndex(['status']);
        });
    }
};
