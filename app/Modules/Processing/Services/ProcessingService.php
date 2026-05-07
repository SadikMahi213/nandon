<?php

namespace App\Modules\Processing\Services;

use App\Engine\Ledger\LedgerManager;
use App\Models\ProcessingBatch;
use App\Models\ProcessingStep;
use App\Models\Product;
use App\Models\Batch;
use App\Modules\Processing\Repositories\ProcessingBatchRepository;
use App\Modules\Shared\Enums\StockMovementType;
use App\Modules\Shared\Enums\ProcessingStage;
use App\Modules\Shared\Contracts\Ledgerable;
use App\Modules\FraudDetection\Services\FraudDetectionService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProcessingService
{
    private ?ProcessingBatch $batch = null;

    public function __construct(
        private ProcessingBatchRepository $repository,
        private LedgerManager $ledgerManager,
        private FraudDetectionService $fraudDetection
    ) {}

    public function createBatch(array $data): ProcessingBatch
    {
        return DB::transaction(function () use ($data) {
            $data['batch_number'] = $this->generateBatchNumber();
            $data['started_at'] = now();

            $batch = $this->repository->create($data);

            $this->batch = $batch;
            $this->ledgerManager->recordFrom($this);

            return $batch->fresh(['product', 'rawMaterialIntake', 'supervisor']);
        });
    }

    public function recordStep(int $batchId, array $data): ProcessingStep
    {
        $batch = $this->repository->findOrFail($batchId);

        $step = DB::transaction(function () use ($batch, $data) {
            $data['processing_batch_id'] = $batch->id;
            $data['performed_by'] = Auth::id();

            $step = ProcessingStep::create($data);

            $batch->update([
                'stage' => $data['stage'],
                'output_quantity' => $data['output_quantity'] ?? $batch->output_quantity,
                'wastage_quantity' => ($batch->wastage_quantity ?? 0) + ($data['wastage'] ?? 0),
            ]);

            if ($data['stage'] === ProcessingStage::COMPLETED->value) {
                $batch->update([
                    'status' => 'completed',
                    'completed_at' => now(),
                ]);

                $yield = $batch->calculateYield();
                $batch->update(['yield_percentage' => $yield]);

                $product = Product::findOrFail($batch->product_id);
                $product->increment('current_stock', $batch->output_quantity);

                Batch::create([
                    'company_id' => $batch->company_id,
                    'batch_number' => 'P-' . $batch->batch_number,
                    'product_id' => $batch->product_id,
                    'initial_quantity' => $batch->output_quantity,
                    'current_quantity' => $batch->output_quantity,
                    'received_date' => now(),
                    'warehouse_id' => 1,
                    'status' => 'active',
                ]);

                $this->fraudDetection->analyzeYield($batch);
            }

            return $step;
        });

        return $step;
    }

    private function generateBatchNumber(): string
    {
        return 'PB-' . date('Ymd') . '-' . strtoupper(Str::random(6));
    }

    public function getLedgerIdentifier(): string
    {
        return 'processing_' . ($this->batch?->id ?? 'new');
    }

    public function getCompanyId(): ?int
    {
        return $this->batch?->company_id;
    }

    public function getStockMovementType(): StockMovementType
    {
        return StockMovementType::PROCESSING_INPUT;
    }

    public function getProductId(): int
    {
        return $this->batch?->product_id ?? 0;
    }

    public function getQuantity(): float
    {
        return $this->batch?->input_quantity ?? 0;
    }

    public function getUnitPrice(): ?float
    {
        return null;
    }

    public function getReferenceId(): ?int
    {
        return $this->batch?->id;
    }

    public function getReferenceType(): ?string
    {
        return ProcessingBatch::class;
    }

    public function getDescription(): ?string
    {
        return "Processing batch: {$this->batch?->batch_number}";
    }

    public function getWarehouseId(): ?int
    {
        return null;
    }

    public function getBatchNumber(): ?string
    {
        return $this->batch?->batch_number;
    }

    public function getVoucherNumber(): string
    {
        return $this->batch?->batch_number ?? '';
    }

    public function getBatchId(): ?int
    {
        return null;
    }
}
