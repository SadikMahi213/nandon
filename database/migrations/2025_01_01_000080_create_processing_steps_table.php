<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('processing_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('processing_batch_id')->constrained()->cascadeOnDelete();
            $table->string('stage');
            $table->foreignId('product_id')->constrained();
            $table->decimal('input_quantity', 12, 2);
            $table->decimal('output_quantity', 12, 2)->default(0);
            $table->decimal('wastage', 12, 2)->default(0);
            $table->decimal('temperature', 5, 2)->nullable();
            $table->integer('duration_minutes')->nullable();
            $table->foreignId('performed_by')->constrained('users');
            $table->text('notes')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('processing_steps');
    }
};
