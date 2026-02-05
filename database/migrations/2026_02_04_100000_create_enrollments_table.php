<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabela enrollments - przypisanie użytkowników do grup zajęć
     */
    public function up(): void
    {
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('class_type_id')->constrained('class_types')->onDelete('cascade');
            $table->date('enrolled_at')->useCurrent();
            $table->date('valid_until')->nullable(); // data ważności karnetu
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            // Jeden user może być zapisany do grupy tylko raz
            $table->unique(['user_id', 'class_type_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
