<?php

namespace App\Modules\Delivery\Services;

use App\Engine\Ledger\LedgerManager;
use App\Models\Delivery;
use App\Models\DeliveryItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Modules\Delivery\Repositories\DeliveryRepository;
use App\Modules\Shared\Enums\StockMovementType;
use App\Modules\Shared\Contracts\Ledgerable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class DeliveryService implements Ledgerable
{
    private ?Delivery $delivery = null;

    public function __construct(
        private DeliveryRepository $repository,
        private LedgerManager $ledgerManager
    ) {}

    public function createDelivery(array $data): Delivery
    {
        return DB::transaction(function () use ($data) {
            $data['delivery_number'] = $this->generateDeliveryNumber();
            $data['created_by'] = Auth::id();

            $delivery = $this->repository->create(collect($data)->except(['items'])->toArray());

            $totalQty = 0;
            $totalAmount = 0;

            foreach ($data['items'] as $item) {
                $orderItem = OrderItem::findOrFail($item['order_item_id']);
                $product = Product::lockForUpdate()->findOrFail($orderItem->product_id);

                if ($product->current_stock < $item['quantity']) {
                    throw new \App\Modules\Shared\Exceptions\InsufficientStockException(
                        $product->name, $product->current_stock, $item['quantity']
                    );
                }

                $deliveryItem = new DeliveryItem([
                    'delivery_id' => $delivery->id,
                    'order_item_id' => $orderItem->id,
                    'product_id' => $orderItem->product_id,
                    'batch_id' => $item['batch_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $orderItem->unit_price,
                    'subtotal' => $item['quantity'] * $orderItem->unit_price,
                ]);
                $delivery->items()->save($deliveryItem);

                $orderItem->increment('delivered_quantity', $item['quantity']);
                $orderItem->decrement('pending_quantity', $item['quantity']);

                $product->decrement('current_stock', $item['quantity']);

                $totalQty += $item['quantity'];
                $totalAmount += $deliveryItem->subtotal;
            }

            $delivery->update([
                'total_quantity' => $totalQty,
                'total_amount' => $totalAmount,
            ]);

            $order = Order::find($data['order_id']);
            $order->increment('paid_amount', $data['paid_amount'] ?? 0);
            $order->decrement('due_amount', $data['paid_amount'] ?? 0);

            if ($order->due_amount <= 0) {
                $order->update(['payment_status' => 'paid']);
            } elseif ($order->paid_amount > 0) {
                $order->update(['payment_status' => 'partial']);
            }

            if ($order->isFullyDelivered()) {
                $order->update(['status' => 'delivered']);
            } else {
                $order->update(['status' => 'partially_delivered']);
            }

            $this->delivery = $delivery;
            foreach ($delivery->items as $dItem) {
                // Record stock deduction for each product
                $this->ledgerManager->recordFrom($this);
            }

            return $delivery->fresh(['items.product', 'order', 'customer']);
        });
    }

    public function markAsDelivered(int $id): Delivery
    {
        $delivery = $this->repository->findOrFail($id);
        $delivery->update([
            'status' => 'delivered',
            'delivery_time' => now(),
        ]);
        return $delivery->fresh();
    }

    public function cancelDelivery(int $id, string $reason = null): Delivery
    {
        return DB::transaction(function () use ($id, $reason) {
            $delivery = $this->repository->findOrFail($id);

            foreach ($delivery->items as $dItem) {
                $product = Product::lockForUpdate()->findOrFail($dItem->product_id);
                $product->increment('current_stock', $dItem->quantity);

                $orderItem = OrderItem::findOrFail($dItem->order_item_id);
                $orderItem->decrement('delivered_quantity', $dItem->quantity);
                $orderItem->increment('pending_quantity', $dItem->quantity);
            }

            $delivery->update([
                'status' => 'cancelled',
                'cancellation_reason' => $reason,
            ]);

            return $delivery->fresh();
        });
    }

    public function verifyDelivery(int $id): Delivery
    {
        $delivery = $this->repository->findOrFail($id);
        $delivery->update([
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);
        return $delivery->fresh();
    }

    private function generateDeliveryNumber(): string
    {
        return 'DLV-' . date('Ymd') . '-' . strtoupper(Str::random(6));
    }

    // Ledgerable interface
    public function getLedgerIdentifier(): string
    {
        return 'delivery_' . ($this->delivery?->id ?? 'new');
    }

    public function getCompanyId(): ?int
    {
        return $this->delivery?->company_id;
    }

    public function getStockMovementType(): StockMovementType
    {
        return StockMovementType::DELIVERY;
    }

    public function getProductId(): int
    {
        return 0; // Overridden per item in calling code
    }

    public function getQuantity(): float
    {
        return $this->delivery?->total_quantity ?? 0;
    }

    public function getUnitPrice(): ?float
    {
        return null;
    }

    public function getReferenceId(): ?int
    {
        return $this->delivery?->id;
    }

    public function getReferenceType(): ?string
    {
        return Delivery::class;
    }

    public function getDescription(): ?string
    {
        return "Delivery: {$this->delivery?->delivery_number}";
    }

    public function getWarehouseId(): ?int
    {
        return $this->delivery?->warehouse_id;
    }

    public function getBatchNumber(): ?string
    {
        return null;
    }

    public function getVoucherNumber(): string
    {
        return $this->delivery?->delivery_number ?? '';
    }

    public function getBatchId(): ?int
    {
        return null;
    }
}
