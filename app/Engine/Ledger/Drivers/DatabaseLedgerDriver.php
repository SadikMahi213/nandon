<?php

namespace App\Engine\Ledger\Drivers;

use App\Engine\Ledger\Contracts\LedgerDriverInterface;
use App\Models\InventoryLedger;
use App\Models\Product;
use App\Modules\Shared\Exceptions\InvalidStockMovementException;
use Illuminate\Support\Facades\DB;

class DatabaseLedgerDriver implements LedgerDriverInterface
{
    public function record(array $data): InventoryLedger
    {
        return DB::transaction(function () use ($data) {
            $product = Product::lockForUpdate()->findOrFail($data['product_id']);

            $stockBefore = $product->current_stock;

            if ($data['movement_type'] === 'out' && $stockBefore < $data['quantity']) {
                throw new InvalidStockMovementException(
                    "Insufficient stock for {$product->name}. Available: {$stockBefore}, Requested: {$data['quantity']}"
                );
            }

            $stockAfter = $data['movement_type'] === 'in'
                ? $stockBefore + $data['quantity']
                : $stockBefore - $data['quantity'];

            $ledger = InventoryLedger::create(array_merge($data, [
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
            ]));

            $product->update(['current_stock' => $stockAfter]);

            return $ledger;
        });
    }

    public function getBalance(int $productId, ?int $warehouseId = null): float
    {
        $query = InventoryLedger::where('product_id', $productId);

        if ($warehouseId) {
            $query->where('warehouse_id', $warehouseId);
        }

        $latest = $query->latest()->first();

        return $latest ? $latest->stock_after : 0;
    }

    public function getBatchBalance(int $batchId): float
    {
        $latest = InventoryLedger::where('batch_id', $batchId)
            ->latest()
            ->first();

        return $latest ? $latest->stock_after : 0;
    }

    public function getMovementHistory(int $productId, array $filters = []): iterable
    {
        $query = InventoryLedger::with(['product', 'batch', 'warehouse', 'creator'])
            ->where('product_id', $productId);

        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }
        if (!empty($filters['movement_type'])) {
            $query->where('movement_type', $filters['movement_type']);
        }
        if (!empty($filters['voucher_type'])) {
            $query->where('voucher_type', $filters['voucher_type']);
        }

        return $query->latest()->paginate($filters['per_page'] ?? 50);
    }

    public function reverseEntry(int $ledgerId): InventoryLedger
    {
        return DB::transaction(function () use ($ledgerId) {
            $original = InventoryLedger::lockForUpdate()->findOrFail($ledgerId);

            $product = Product::lockForUpdate()->findOrFail($original->product_id);

            $reverseMovement = $original->movement_type === 'in' ? 'out' : 'in';
            $reverseQuantity = $original->quantity;

            $stockBefore = $product->current_stock;

            if ($reverseMovement === 'out' && $stockBefore < $reverseQuantity) {
                throw new InvalidStockMovementException(
                    "Cannot reverse entry: insufficient stock. Available: {$stockBefore}"
                );
            }

            $stockAfter = $reverseMovement === 'in'
                ? $stockBefore + $reverseQuantity
                : $stockBefore - $reverseQuantity;

            $reversal = InventoryLedger::create([
                'company_id' => $original->company_id,
                'product_id' => $original->product_id,
                'batch_id' => $original->batch_id,
                'warehouse_id' => $original->warehouse_id,
                'voucher_type' => $original->voucher_type . '_reversal',
                'voucher_number' => $original->voucher_number . '-REV-' . $ledgerId,
                'reference_type' => get_class($original),
                'reference_id' => $original->id,
                'movement_type' => $reverseMovement,
                'quantity' => $reverseQuantity,
                'unit_price' => $original->unit_price,
                'total_price' => $original->total_price,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'batch_number' => $original->batch_number,
                'description' => "Reversal of entry #{$original->id}: {$original->description}",
                'created_by' => auth()->id(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            $product->update(['current_stock' => $stockAfter]);

            return $reversal;
        });
    }

    public function validateMovement(array $data): bool
    {
        if ($data['movement_type'] === 'out') {
            $product = Product::find($data['product_id']);
            if (!$product || $product->current_stock < $data['quantity']) {
                return false;
            }
        }
        return true;
    }
}
