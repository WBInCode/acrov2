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
        Schema::create('children', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->constrained('users')->onDelete('cascade');
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->date('birth_date')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('parent_id');
        });

        // Add child_id to enrollments (nullable — null means the user themselves)
        Schema::table('enrollments', function (Blueprint $table) {
            $table->unsignedBigInteger('child_id')->nullable()->after('user_id');
            $table->foreign('child_id')->references('id')->on('children')->onDelete('cascade');
        });

        // Add child_id to attendances
        Schema::table('attendances', function (Blueprint $table) {
            $table->unsignedBigInteger('child_id')->nullable()->after('user_id');
            $table->foreign('child_id')->references('id')->on('children')->onDelete('cascade');
        });

        // Add child_id to payments
        Schema::table('payments', function (Blueprint $table) {
            $table->unsignedBigInteger('child_id')->nullable()->after('user_id');
            $table->foreign('child_id')->references('id')->on('children')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['child_id']);
            $table->dropColumn('child_id');
        });
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropForeign(['child_id']);
            $table->dropColumn('child_id');
        });
        Schema::table('enrollments', function (Blueprint $table) {
            $table->dropForeign(['child_id']);
            $table->dropColumn('child_id');
        });
        Schema::dropIfExists('children');
    }
};
