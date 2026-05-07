<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('due_reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained();
            $table->decimal('due_amount', 14, 2);
            $table->decimal('reminded_amount', 14, 2)->default(0);
            $table->date('due_date');
            $table->date('reminder_date')->nullable();
            $table->enum('reminder_type', ['sms', 'call', 'visit', 'auto'])->default('auto');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->enum('status', ['pending', 'sent', 'resolved', 'overdue'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('due_reminders');
    }
};
