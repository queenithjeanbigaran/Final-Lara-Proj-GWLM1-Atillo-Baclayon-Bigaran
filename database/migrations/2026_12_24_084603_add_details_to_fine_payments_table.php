<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fine_payments', function (Blueprint $table) {
            $table->foreignId('borrowing_id')
                ->constrained('borrowings')
                ->restrictOnDelete();

            $table->decimal('fine_amount', 10, 2);
            $table->decimal('amount_paid', 10, 2)->default(0);
            $table->date('payment_date')->nullable();
            $table->string('payment_method')->nullable();
            $table->string('status')->default('unpaid');
            $table->text('notes')->nullable();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::table('fine_payments', function (Blueprint $table) {
            $table->dropForeign(['borrowing_id']);
            $table->dropIndex(['status']);
            $table->dropColumn([
                'borrowing_id',
                'fine_amount',
                'amount_paid',
                'payment_date',
                'payment_method',
                'status',
                'notes',
            ]);
        });
    }
};