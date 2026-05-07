<?php

namespace App\Engine\Stock;

use App\Models\Product;
use App\Models\Batch;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class StockManager
{
    public function getAvailableStock(int $productId, ?int $warehouseId = null): float
    {
        $cacheKey = "stock:product:{$productId}" . ($warehouseId ? ":warehouse:{$warehouseId}" : '');

        return Cache::remember($cacheKey, 60, function () use ($productId, $warehouseId) {
            $product = Product::find($productId);
            if (!$product) {
                return 0;
            }
            return $product->current_stock;
        });
    }

    public function getAvailableBatches(int $productId, ?int $warehouseId = null): iterable
    {
        $query = Batch::where('product_id', $productId)
            ->where('status', 'active')
            ->where('current_quantity', '>', 0);

        if ($warehouseId) {
            $query->where('warehouse_id', $warehouseId);
        }

        return $query->orderBy('expiry_date')->get();
    }

    public function isStockSufficient(int $productId, float $quantity, ?int $warehouseId = null): bool
    {
        return $this->getAvailableStock($productId, $warehouseId) >= $quantity;
    }

    public function getLowStockProducts(): iterable
    {
        return Product::whereColumn('current_stock', '<=', 'minimum_stock')
            ->where('is_active', true)
            ->get();
    }

    public function getOverstockedProducts(): iterable
    {
        return Product::whereNotNull('maximum_stock')
            ->whereColumn('current_stock', '>=', 'maximum_stock')
            ->where('is_active', true)
            ->get();
    }

    public function getStockValue(): float
    {
        return Product::where('is_active', true)
            ->select(DB::raw('SUM(current_stock * cost_price) as total_value'))
            ->first()
            ->total_value ?? 0;
    }

    public function clearStockCache(int $productId, ?int $warehouseId = null): void
    {
        $cacheKey = "stock:product:{$productId}" . ($warehouseId ? ":warehouse:{$warehouseId}" : '');
        Cache::forget($cacheKey);
    }

    public function getStockSummary(): array
    {
        return Cache::remember('stock:summary', 300, function () {
            return [
                'total_products' => Product::where('is_active', true)->count(),
                'total_stock_value' => $this->getStockValue(),
                'low_stock_count' => $this->getLowStockProducts()->count(),
                'out_of_stock_count' => Product::where('current_stock', '<=', 0)->where('is_active', true)->count(),
            ];
        });
    }
}
