<?php

namespace App\Modules\Order\Listeners;

use App\Modules\Order\Events\OrderStatusChanged;
use App\Modules\Shared\Enums\OrderStatus;
use Illuminate\Support\Facades\Log;

class UpdateStockOnOrderStatus
{
    public function handle(OrderStatusChanged $event): void
    {
        $order = $event->order;

        if ($event->newStatus === OrderStatus::CANCELLED->value && in_array($event->oldStatus, [
            OrderStatus::CONFIRMED->value,
            OrderStatus::PROCESSING->value,
            OrderStatus::READY->value,
        ])) {
            // Stock restoration on cancellation handled by delivery cancellation
            Log::info('Order cancelled, pending delivery adjustments', [
                'order_number' => $order->order_number,
            ]);
        }
    }
}
