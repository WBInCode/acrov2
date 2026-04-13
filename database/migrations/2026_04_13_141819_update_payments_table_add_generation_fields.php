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
        Schema::table('payments', function (Blueprint $table) {
            // Status: pending (nieopłacone), paid (opłacone), overdue (zaległe)
            $table->string('status', 20)->default('pending')->after('description');
            // Termin płatności
            $table->date('due_date')->nullable()->after('status');
            // Etykieta okresu, np. "Kwiecień 2026"
            $table->string('period_label', 100)->nullable()->after('due_date');
            // Kto wygenerował (admin)
            $table->unsignedBigInteger('generated_by')->nullable()->after('period_label');
            // Kiedy opłacone
            $table->timestamp('paid_at')->nullable()->after('generated_by');
            // Powiązanie z potwierdzeniem płatności
            $table->unsignedBigInteger('payment_confirmation_id')->nullable()->after('paid_at');

            $table->foreign('generated_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('payment_confirmation_id')->references('id')->on('payment_confirmations')->nullOnDelete();

            $table->index(['user_id', 'status']);
            $table->index(['status', 'due_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['generated_by']);
            $table->dropForeign(['payment_confirmation_id']);
            $table->dropIndex(['user_id', 'status']);
            $table->dropIndex(['status', 'due_date']);
            $table->dropColumn(['status', 'due_date', 'period_label', 'generated_by', 'paid_at', 'payment_confirmation_id']);
        });
    }
};
