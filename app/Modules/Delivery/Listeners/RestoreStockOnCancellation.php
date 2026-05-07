<?php

namespace App\Modules\Delivery\Listeners;

use App\Modules\Delivery\Events\DeliveryCancelled;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RestoreStockOnCancellation
{
    public function handle(DeliveryCancelled $event): void
    {
        $delivery = $event->delivery;

        DB::transaction(function () use ($delivery) {
            foreach ($delivery->items as $item) {
                $product = Product::lockForUpdate()->find($item->product_id);
                if ($product) {
                    $product->increment('current_stock', $item->quantity);
                }

                $orderItem = OrderItem::find($item->order_item_id);
                if ($orderItem) {
                    $orderItem->decrement('delivered_quantity', $item->quantity);
                    $orderItem->increment('pending_quantity', $item->quantity);
                }
            }
        });

        Log::info('Stock restored from cancelled delivery', [
            'delivery_number' => $delivery->delivery_number,
        ]);
    }
}
