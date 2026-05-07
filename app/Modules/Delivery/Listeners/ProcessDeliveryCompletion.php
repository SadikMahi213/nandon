<?php

namespace App\Modules\Delivery\Listeners;

use App\Modules\Delivery\Events\DeliveryCompleted;
use App\Models\Order;
use Illuminate\Support\Facades\Log;

class ProcessDeliveryCompletion
{
    public function handle(DeliveryCompleted $event): void
    {
        $delivery = $event->delivery;
        $order = $delivery->order;

        if ($order->isFullyDelivered()) {
            $order->update(['status' => 'delivered']);
        } else {
            $order->update(['status' => 'partially_delivered']);
        }

        Log::info('Delivery completed', [
            'delivery_number' => $delivery->delivery_number,
            'order_number' => $order->order_number,
        ]);
    }
}
