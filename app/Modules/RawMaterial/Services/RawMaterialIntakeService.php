<?php

namespace App\Modules\RawMaterial\Services;

use App\Engine\Ledger\LedgerManager;
use App\Models\RawMaterialIntake;
use App\Models\Product;
use App\Models\Batch;
use App\Modules\RawMaterial\Repositories\RawMaterialIntakeRepository;
use App\Modules\Shared\Enums\StockMovementType;
use App\Modules\Shared\Contracts\Ledgerable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class RawMaterialIntakeService implements Ledgerable
{
    private RawMaterialIntake $intake;

    public function __construct(
        private RawMaterialIntakeRepository $repository,
        private LedgerManager $ledgerManager
    ) {}

    public function createIntake(array $data): RawMaterialIntake
    {
        return DB::transaction(function () use ($data) {
            $data['intake_number'] = $this->generateIntakeNumber();
            $data['received_by'] = Auth::id();
            $data['net_weight'] = ($data['gross_weight'] ?? 0) - ($data['tare_weight'] ?? 0);
            $data['total_amount'] = $data['net_weight'] * ($data['unit_price'] ?? 0);
            $data['batch_number'] = $data['batch_number'] ?? $this->generateBatchNumber();

            $intake = $this->repository->create($data);

            $product = Product::findOrFail($data['product_id']);
            $product->current_stock += $data['net_weight'];
            $product->save();

            Batch::create([
                'company_id' => $data['company_id'] ?? Auth::user()->company_id,
                'batch_number' => $data['batch_number'],
                'product_id' => $data['product_id'],
                'initial_quantity' => $data['net_weight'],
                'current_quantity' => $data['net_weight'],
                'unit_price' => $data['unit_price'] ?? 0,
                'received_date' => now(),
                'supplier_id' => $data['supplier_id'],
                'warehouse_id' => $data['warehouse_id'],
                'status' => 'active',
            ]);

            $this->intake = $intake;
            $this->ledgerManager->recordFrom($this);

            return $intake;
        });
    }

    public function approveIntake(int $id): RawMaterialIntake
    {
        $intake = $this->repository->findOrFail($id);
        $intake->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);
        return $intake->fresh();
    }

    private function generateIntakeNumber(): string
    {
        return 'INT-' . date('Ymd') . '-' . strtoupper(Str::random(6));
    }

    private function generateBatchNumber(): string
    {
        return 'B-' . date('Ymd') . '-' . strtoupper(Str::random(4));
    }

    public function getLedgerIdentifier(): string
    {
        return 'raw_material_intake_' . $this->intake->id;
    }

    public function getCompanyId(): ?int
    {
        return $this->intake->company_id;
    }

    public function getStockMovementType(): StockMovementType
    {
        return StockMovementType::PURCHASE;
    }

    public function getProductId(): int
    {
        return $this->intake->product_id;
    }

    public function getQuantity(): float
    {
        return $this->intake->net_weight;
    }

    public function getUnitPrice(): ?float
    {
        return $this->intake->unit_price;
    }

    public function getReferenceId(): ?int
    {
        return $this->intake->id;
    }

    public function getReferenceType(): ?string
    {
        return RawMaterialIntake::class;
    }

    public function getDescription(): ?string
    {
        return "Raw material intake: {$this->intake->intake_number} - {$this->intake->net_weight} kg";
    }

    public function getWarehouseId(): ?int
    {
        return $this->intake->warehouse_id;
    }

    public function getBatchNumber(): ?string
    {
        return $this->intake->batch_number;
    }

    public function getVoucherNumber(): string
    {
        return $this->intake->intake_number;
    }

    public function getBatchId(): ?int
    {
        return null;
    }
}
