<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fraud_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->morphs('alertable');
            $table->string('type');
            $table->string('severity');
            $table->text('description');
            $table->json('metadata')->nullable();
            $table->decimal('expected_value', 14, 2)->nullable();
            $table->decimal('actual_value', 14, 2)->nullable();
            $table->decimal('deviation_percentage', 5, 2)->nullable();
            $table->foreignId('flagged_by')->nullable()->constrained('users');
            $table->timestamp('resolved_at')->nullable();
            $table->foreignId('resolved_by')->nullable()->constrained('users');
            $table->text('resolution_notes')->nullable();
            $table->enum('status', ['open', 'investigating', 'resolved', 'false_alarm'])->default('open');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fraud_alerts');
    }
};
