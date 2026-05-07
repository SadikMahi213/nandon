<?php

namespace App\Modules\Processing\Jobs;

use App\Models\ProcessingBatch;
use App\Models\Product;
use App\Models\Batch;
use App\Modules\FraudDetection\Services\FraudDetectionService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;

class CompleteProcessingBatchJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public ProcessingBatch $batch
    ) {}

    public function handle(FraudDetectionService $fraudService): void
    {
        DB::transaction(function () {
            $yield = $this->batch->calculateYield();
            $this->batch->update([
                'yield_percentage' => $yield,
                'status' => 'completed',
                'completed_at' => now(),
            ]);

            $product = Product::lockForUpdate()->findOrFail($this->batch->product_id);
            $product->increment('current_stock', $this->batch->output_quantity);

            Batch::create([
                'company_id' => $this->batch->company_id,
                'batch_number' => 'P-' . $this->batch->batch_number,
                'product_id' => $this->batch->product_id,
                'initial_quantity' => $this->batch->output_quantity,
                'current_quantity' => $this->batch->output_quantity,
                'received_date' => now(),
                'warehouse_id' => 1,
                'status' => 'active',
            ]);
        });

        $fraudService->analyzeYield($this->batch);
    }
}
