<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('children')) {
            Schema::create('children', function (Blueprint $table) {
                $table->id();
                $table->foreignId('parent_id')->constrained('users')->cascadeOnDelete();
                $table->string('first_name');
                $table->string('last_name');
                $table->date('birth_date')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        // Children can be enrolled in groups (like users)
        Schema::create('child_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->constrained()->cascadeOnDelete();
            $table->foreignId('group_id')->constrained()->cascadeOnDelete();
            $table->date('enrolled_at')->default(DB::raw('CURRENT_DATE'));
            $table->date('valid_until')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['child_id', 'group_id']);
        });

        // Attendance for children
        Schema::create('child_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_session_id')->constrained()->cascadeOnDelete();
            $table->foreignId('child_id')->constrained()->cascadeOnDelete();
            $table->string('status')->default('none'); // none, present, absent, excused
            $table->timestamps();
            $table->unique(['training_session_id', 'child_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('child_attendances');
        Schema::dropIfExists('child_enrollments');
        Schema::dropIfExists('children');
    }
};
