<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('delivery_number')->unique();
            $table->foreignId('order_id')->constrained();
            $table->foreignId('customer_id')->constrained();
            $table->foreignId('warehouse_id')->constrained();
            $table->foreignId('driver_id')->nullable()->constrained('users');
            $table->string('vehicle_number')->nullable();
            $table->date('delivery_date');
            $table->time('departure_time')->nullable();
            $table->time('delivery_time')->nullable();
            $table->decimal('total_quantity', 12, 2);
            $table->decimal('total_amount', 14, 2);
            $table->decimal('delivery_charge', 10, 2)->default(0);
            $table->enum('status', ['pending', 'loading', 'in_transit', 'delivered', 'partial', 'cancelled'])->default('pending');
            $table->text('delivery_address')->nullable();
            $table->text('notes')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('verified_by')->nullable()->constrained('users');
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};
