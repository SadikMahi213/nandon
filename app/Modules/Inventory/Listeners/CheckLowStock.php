<?php

namespace App\Modules\Inventory\Listeners;

use App\Modules\Inventory\Events\StockMovementRecorded;
use App\Models\Product;
use Illuminate\Support\Facades\Log;

class CheckLowStock
{
    public function handle(StockMovementRecorded $event): void
    {
        $product = Product::find($event->ledger->product_id);

        if ($product && $product->isLowStock()) {
            Log::warning('Low stock alert', [
                'product' => $product->name,
                'sku' => $product->sku,
                'current_stock' => $product->current_stock,
                'minimum_stock' => $product->minimum_stock,
            ]);

            // Notify relevant users
            dispatch(new \App\Modules\Notification\Jobs\SendLowStockNotification($product));
        }
    }
}
