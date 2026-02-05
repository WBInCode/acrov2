<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Step 1: Rename existing class_types table to groups
        Schema::rename('class_types', 'groups');

        // Step 2: Create new class_types table for activity types (e.g., "Akrobatyka", "Balet")
        Schema::create('class_types', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "Akrobatyka"
            $table->text('description')->nullable();
            $table->string('icon')->nullable(); // For display on landing page
            $table->timestamps();
        });

        // Step 3: Add class_type_id foreign key to groups table
        Schema::table('groups', function (Blueprint $table) {
            $table->foreignId('class_type_id')->nullable()->after('id')->constrained('class_types')->onDelete('cascade');
        });

        // Step 4: Extract unique class types from existing group names and create them
        $uniqueNames = DB::table('groups')
            ->select('name')
            ->distinct()
            ->get()
            ->pluck('name');

        foreach ($uniqueNames as $name) {
            DB::table('class_types')->insert([
                'name' => $name,
                'description' => "Zajęcia z " . strtolower($name),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Step 5: Link groups to their class types
        $classTypes = DB::table('class_types')->get();
        foreach ($classTypes as $classType) {
            DB::table('groups')
                ->where('name', $classType->name)
                ->update(['class_type_id' => $classType->id]);
        }

        // Step 6: Make class_type_id required
        Schema::table('groups', function (Blueprint $table) {
            $table->foreignId('class_type_id')->nullable(false)->change();
        });

        // Step 7: Rename class_type_id to group_id in related tables
        // Training Sessions
        Schema::table('training_sessions', function (Blueprint $table) {
            $table->dropForeign(['class_type_id']);
        });
        Schema::table('training_sessions', function (Blueprint $table) {
            $table->renameColumn('class_type_id', 'group_id');
        });
        Schema::table('training_sessions', function (Blueprint $table) {
            $table->foreign('group_id')->references('id')->on('groups')->onDelete('cascade');
        });

        // Enrollments
        Schema::table('enrollments', function (Blueprint $table) {
            $table->dropForeign(['class_type_id']);
        });
        Schema::table('enrollments', function (Blueprint $table) {
            $table->renameColumn('class_type_id', 'group_id');
        });
        Schema::table('enrollments', function (Blueprint $table) {
            $table->foreign('group_id')->references('id')->on('groups')->onDelete('cascade');
        });

        // Group Coaches
        Schema::table('group_coaches', function (Blueprint $table) {
            $table->dropForeign(['class_type_id']);
        });
        Schema::table('group_coaches', function (Blueprint $table) {
            $table->renameColumn('class_type_id', 'group_id');
        });
        Schema::table('group_coaches', function (Blueprint $table) {
            $table->foreign('group_id')->references('id')->on('groups')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverse step 7: Rename group_id back to class_type_id
        Schema::table('group_coaches', function (Blueprint $table) {
            $table->dropForeign(['group_id']);
        });
        Schema::table('group_coaches', function (Blueprint $table) {
            $table->renameColumn('group_id', 'class_type_id');
        });
        Schema::table('group_coaches', function (Blueprint $table) {
            $table->foreign('class_type_id')->references('id')->on('class_types')->onDelete('cascade');
        });

        Schema::table('enrollments', function (Blueprint $table) {
            $table->dropForeign(['group_id']);
        });
        Schema::table('enrollments', function (Blueprint $table) {
            $table->renameColumn('group_id', 'class_type_id');
        });
        Schema::table('enrollments', function (Blueprint $table) {
            $table->foreign('class_type_id')->references('id')->on('class_types')->onDelete('cascade');
        });

        Schema::table('training_sessions', function (Blueprint $table) {
            $table->dropForeign(['group_id']);
        });
        Schema::table('training_sessions', function (Blueprint $table) {
            $table->renameColumn('group_id', 'class_type_id');
        });
        Schema::table('training_sessions', function (Blueprint $table) {
            $table->foreign('class_type_id')->references('id')->on('class_types')->onDelete('cascade');
        });

        // Reverse step 3: Remove class_type_id from groups
        Schema::table('groups', function (Blueprint $table) {
            $table->dropForeign(['class_type_id']);
            $table->dropColumn('class_type_id');
        });

        // Reverse step 2: Drop new class_types table
        Schema::dropIfExists('class_types');

        // Reverse step 1: Rename groups back to class_types
        Schema::rename('groups', 'class_types');
    }
};
