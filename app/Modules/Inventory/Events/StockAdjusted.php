<?php

namespace App\Modules\Inventory\Events;

use App\Models\Product;
use App\Models\InventoryLedger;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class StockAdjusted
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Product $product,
        public InventoryLedger $ledger,
        public float $oldQuantity,
        public float $newQuantity
    ) {}
}
