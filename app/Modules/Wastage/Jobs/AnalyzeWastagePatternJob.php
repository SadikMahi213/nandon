<?php

namespace App\Modules\Wastage\Jobs;

use App\Models\Wastage;
use App\Models\ProcessingBatch;
use App\Modules\FraudDetection\Services\FraudDetectionService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class AnalyzeWastagePatternJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Wastage $wastage
    ) {}

    public function handle(FraudDetectionService $fraudService): void
    {
        $fraudService->analyzeWastagePattern($this->wastage);
    }
}
