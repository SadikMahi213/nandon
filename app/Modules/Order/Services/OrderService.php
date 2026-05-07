<?php

namespace App\Modules\Order\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Modules\Order\Repositories\OrderRepository;
use App\Modules\Shared\Enums\OrderStatus;
use App\Modules\Shared\Exceptions\InsufficientStockException;
use App\Engine\Stock\StockManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class OrderService
{
    public function __construct(
        private OrderRepository $repository,
        private StockManager $stockManager
    ) {}

    public function createOrder(array $data): Order
    {
        return DB::transaction(function () use ($data) {
            $data['order_number'] = $this->generateOrderNumber();
            $data['created_by'] = Auth::id();
            $data['order_date'] = $data['order_date'] ?? now()->toDateString();

            $order = $this->repository->create(collect($data)->except(['items'])->toArray());

            $total = 0;
            foreach ($data['items'] as $item) {
                if (!$this->stockManager->isStockSufficient($item['product_id'], $item['quantity'], $data['warehouse_id'] ?? null)) {
                    throw new InsufficientStockException(
                        Product::find($item['product_id'])?->name ?? 'Unknown',
                        0,
                        $item['quantity']
                    );
                }

                $product = \App\Models\Product::findOrFail($item['product_id']);
                $subtotal = $item['quantity'] * $item['unit_price'];
                $itemTotal = $subtotal - ($item['discount'] ?? 0);

                $orderItem = new OrderItem([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'delivered_quantity' => 0,
                    'pending_quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $subtotal,
                    'discount' => $item['discount'] ?? 0,
                    'total' => $itemTotal,
                ]);
                $order->items()->save($orderItem);
                $total += $itemTotal;
            }

            $order->update([
                'subtotal' => $total,
                'total' => $total - ($data['discount'] ?? 0),
                'due_amount' => $total - ($data['discount'] ?? 0),
            ]);

            return $order->fresh(['items.product', 'customer']);
        });
    }

    public function approveOrder(int $id): Order
    {
        $order = $this->repository->findOrFail($id);
        $order->update([
            'status' => OrderStatus::CONFIRMED->value,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);
        return $order->fresh();
    }

    public function cancelOrder(int $id, string $reason = null): Order
    {
        $order = $this->repository->findOrFail($id);
        $order->update([
            'status' => OrderStatus::CANCELLED->value,
            'cancellation_reason' => $reason,
        ]);
        return $order->fresh();
    }

    public function markAsProcessing(int $id): Order
    {
        $order = $this->repository->findOrFail($id);
        $order->update(['status' => OrderStatus::PROCESSING->value]);
        return $order->fresh();
    }

    public function markAsReady(int $id): Order
    {
        $order = $this->repository->findOrFail($id);
        $order->update(['status' => OrderStatus::READY->value]);
        return $order->fresh();
    }

    private function generateOrderNumber(): string
    {
        return 'ORD-' . date('Ymd') . '-' . strtoupper(Str::random(6));
    }
}
