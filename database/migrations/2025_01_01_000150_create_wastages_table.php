<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wastages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('wastage_number')->unique();
            $table->foreignId('product_id')->constrained();
            $table->foreignId('batch_id')->nullable()->constrained();
            $table->foreignId('processing_batch_id')->nullable()->constrained();
            $table->foreignId('warehouse_id')->constrained();
            $table->decimal('quantity', 12, 2);
            $table->enum('wastage_type', ['processing', 'spoilage', 'damage', 'expired', 'other']);
            $table->string('reason')->nullable();
            $table->decimal('estimated_loss', 14, 2)->default(0);
            $table->foreignId('reported_by')->constrained('users');
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamp('approved_at')->nullable();
            $table->enum('status', ['reported', 'approved', 'rejected'])->default('reported');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wastages');
    }
};
