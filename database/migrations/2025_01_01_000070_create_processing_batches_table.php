<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('processing_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('batch_number')->unique();
            $table->foreignId('raw_material_intake_id')->nullable()->constrained();
            $table->foreignId('product_id')->constrained();
            $table->decimal('input_quantity', 12, 2);
            $table->decimal('output_quantity', 12, 2)->default(0);
            $table->decimal('wastage_quantity', 12, 2)->default(0);
            $table->decimal('yield_percentage', 5, 2)->default(0);
            $table->string('stage')->default('received');
            $table->foreignId('supervisor_id')->constrained('users');
            $table->foreignId('operator_id')->nullable()->constrained('users');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['in_progress', 'completed', 'on_hold', 'cancelled'])->default('in_progress');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('processing_batches');
    }
};
