<?php

namespace App\Modules\Inventory\Jobs;

use App\Models\Product;
use App\Models\InventoryLedger;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RecalculateStockJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public ?int $productId = null
    ) {}

    public function handle(): void
    {
        $products = $this->productId
            ? Product::where('id', $this->productId)->get()
            : Product::all();

        foreach ($products as $product) {
            $calculatedStock = InventoryLedger::where('product_id', $product->id)
                ->select(DB::raw("
                    SUM(CASE WHEN movement_type = 'in' THEN quantity ELSE 0 END) -
                    SUM(CASE WHEN movement_type = 'out' THEN quantity ELSE 0 END) as balance
                "))
                ->first()
                ->balance ?? 0;

            if (abs($product->current_stock - $calculatedStock) > 0.01) {
                Log::warning("Stock mismatch detected for {$product->name}", [
                    'product_id' => $product->id,
                    'system_stock' => $product->current_stock,
                    'ledger_balance' => $calculatedStock,
                ]);

                $product->update(['current_stock' => max(0, $calculatedStock)]);
            }
        }
    }
}
