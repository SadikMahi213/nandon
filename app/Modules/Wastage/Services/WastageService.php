<?php

namespace App\Modules\Wastage\Services;

use App\Engine\Ledger\LedgerManager;
use App\Models\Product;
use App\Models\Wastage;
use App\Modules\Wastage\Repositories\WastageRepository;
use App\Modules\Shared\Enums\StockMovementType;
use App\Modules\Shared\Contracts\Ledgerable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class WastageService implements Ledgerable
{
    private ?Wastage $wastage = null;

    public function __construct(
        private WastageRepository $repository,
        private LedgerManager $ledgerManager
    ) {}

    public function reportWastage(array $data): Wastage
    {
        return DB::transaction(function () use ($data) {
            $data['wastage_number'] = $this->generateWastageNumber();
            $data['reported_by'] = Auth::id();
            $data['estimated_loss'] = ($data['quantity'] ?? 0) * (Product::find($data['product_id'])?->cost_price ?? 0);

            $wastage = $this->repository->create($data);

            if ($data['status'] === 'approved') {
                $this->applyWastage($wastage);
            }

            $this->wastage = $wastage;
            return $wastage->fresh(['product', 'warehouse']);
        });
    }

    public function approveWastage(int $id): Wastage
    {
        return DB::transaction(function () use ($id) {
            $wastage = $this->repository->findOrFail($id);
            $wastage->update([
                'status' => 'approved',
                'approved_by' => Auth::id(),
                'approved_at' => now(),
            ]);

            $this->applyWastage($wastage);

            return $wastage->fresh();
        });
    }

    private function applyWastage(Wastage $wastage): void
    {
        $product = Product::lockForUpdate()->findOrFail($wastage->product_id);
        $product->decrement('current_stock', $wastage->quantity);

        $this->wastage = $wastage;
        $this->ledgerManager->recordFrom($this);
    }

    private function generateWastageNumber(): string
    {
        return 'WST-' . date('Ymd') . '-' . strtoupper(Str::random(6));
    }

    // Ledgerable interface
    public function getLedgerIdentifier(): string
    {
        return 'wastage_' . ($this->wastage?->id ?? 'new');
    }

    public function getCompanyId(): ?int
    {
        return $this->wastage?->company_id;
    }

    public function getStockMovementType(): StockMovementType
    {
        return StockMovementType::WASTAGE;
    }

    public function getProductId(): int
    {
        return $this->wastage?->product_id ?? 0;
    }

    public function getQuantity(): float
    {
        return $this->wastage?->quantity ?? 0;
    }

    public function getUnitPrice(): ?float
    {
        return null;
    }

    public function getReferenceId(): ?int
    {
        return $this->wastage?->id;
    }

    public function getReferenceType(): ?string
    {
        return Wastage::class;
    }

    public function getDescription(): ?string
    {
        return "Wastage: {$this->wastage?->wastage_number} - {$this->wastage?->quantity} kg";
    }

    public function getWarehouseId(): ?int
    {
        return $this->wastage?->warehouse_id;
    }

    public function getBatchNumber(): ?string
    {
        return null;
    }

    public function getVoucherNumber(): string
    {
        return $this->wastage?->wastage_number ?? '';
    }

    public function getBatchId(): ?int
    {
        return $this->wastage?->batch_id;
    }
}
