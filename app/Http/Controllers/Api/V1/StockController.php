<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Product;
use App\Models\InventoryLedger;
use App\Engine\Stock\StockManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class StockController extends Controller
{
    public function __construct(
        private StockManager $stockManager
    ) {}

    public function productStock(Product $product): JsonResponse
    {
        return response()->json([
            'product' => $product->name,
            'current_stock' => $product->current_stock,
            'minimum_stock' => $product->minimum_stock,
            'maximum_stock' => $product->maximum_stock,
            'is_low_stock' => $product->isLowStock(),
            'is_out_of_stock' => $product->isOutOfStock(),
            'batches' => $product->batches()->where('current_quantity', '>', 0)->get(),
        ]);
    }

    public function lowStock(): JsonResponse
    {
        $products = $this->stockManager->getLowStockProducts()->load('category');
        return response()->json($products);
    }

    public function summary(): JsonResponse
    {
        return response()->json($this->stockManager->getStockSummary());
    }

    public function ledger(Request $request, Product $product): JsonResponse
    {
        $ledger = InventoryLedger::where('product_id', $product->id)
            ->with(['warehouse', 'creator'])
            ->when($request->from, fn ($q, $v) => $q->whereDate('created_at', '>=', $v))
            ->when($request->to, fn ($q, $v) => $q->whereDate('created_at', '<=', $v))
            ->latest()
            ->paginate($request->per_page ?? 50);

        return response()->json($ledger);
    }
}
