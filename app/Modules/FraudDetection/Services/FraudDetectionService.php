<?php

namespace App\Modules\FraudDetection\Services;

use App\Models\FraudAlert;
use App\Models\ProcessingBatch;
use App\Models\RawMaterialIntake;
use App\Models\Wastage;
use Illuminate\Support\Facades\Auth;

class FraudDetectionService
{
    private const YIELD_THRESHOLD_MIN = 60;
    private const YIELD_THRESHOLD_MAX = 85;
    private const WASTAGE_THRESHOLD = 10;

    public function analyzeYield(ProcessingBatch $batch): ?FraudAlert
    {
        $yield = $batch->calculateYield();

        if ($yield < self::YIELD_THRESHOLD_MIN || $yield > self::YIELD_THRESHOLD_MAX) {
            $deviation = $yield < self::YIELD_THRESHOLD_MIN
                ? (self::YIELD_THRESHOLD_MIN - $yield)
                : ($yield - self::YIELD_THRESHOLD_MAX);

            return FraudAlert::create([
                'company_id' => $batch->company_id,
                'alertable_type' => ProcessingBatch::class,
                'alertable_id' => $batch->id,
                'type' => 'abnormal_yield',
                'severity' => $deviation > 20 ? 'critical' : ($deviation > 10 ? 'high' : 'medium'),
                'description' => "Abnormal yield detected for batch {$batch->batch_number}: {$yield}%",
                'metadata' => [
                    'batch_number' => $batch->batch_number,
                    'input_quantity' => $batch->input_quantity,
                    'output_quantity' => $batch->output_quantity,
                    'expected_yield_min' => self::YIELD_THRESHOLD_MIN,
                    'expected_yield_max' => self::YIELD_THRESHOLD_MAX,
                ],
                'expected_value' => ($batch->input_quantity * (self::YIELD_THRESHOLD_MIN + self::YIELD_THRESHOLD_MAX) / 2) / 100,
                'actual_value' => $batch->output_quantity,
                'deviation_percentage' => $deviation,
                'flagged_by' => Auth::id(),
                'status' => 'open',
            ]);
        }

        return null;
    }

    public function analyzeWastagePattern(Wastage $wastage): ?FraudAlert
    {
        $recentWastages = Wastage::where('product_id', $wastage->product_id)
            ->where('created_at', '>=', now()->subDays(30))
            ->where('status', 'approved')
            ->sum('quantity');

        $totalProcessed = ProcessingBatch::where('product_id', $wastage->product_id)
            ->where('created_at', '>=', now()->subDays(30))
            ->sum('input_quantity');

        if ($totalProcessed > 0) {
            $wastagePercentage = ($recentWastages / $totalProcessed) * 100;

            if ($wastagePercentage > self::WASTAGE_THRESHOLD) {
                return FraudAlert::create([
                    'company_id' => $wastage->company_id,
                    'alertable_type' => Wastage::class,
                    'alertable_id' => $wastage->id,
                    'type' => 'abnormal_wastage',
                    'severity' => $wastagePercentage > 20 ? 'critical' : 'high',
                    'description' => "High wastage detected: {$wastagePercentage}% over 30 days",
                    'metadata' => [
                        'product_id' => $wastage->product_id,
                        'period_wastage' => $recentWastages,
                        'period_processed' => $totalProcessed,
                    ],
                    'expected_value' => ($totalProcessed * self::WASTAGE_THRESHOLD) / 100,
                    'actual_value' => $recentWastages,
                    'deviation_percentage' => $wastagePercentage - self::WASTAGE_THRESHOLD,
                    'flagged_by' => Auth::id(),
                    'status' => 'open',
                ]);
            }
        }

        return null;
    }

    public function analyzePriceAnomaly(RawMaterialIntake $intake): ?FraudAlert
    {
        $avgPrice = RawMaterialIntake::where('product_id', $intake->product_id)
            ->where('id', '!=', $intake->id)
            ->where('created_at', '>=', now()->subDays(30))
            ->avg('unit_price');

        if ($avgPrice > 0) {
            $deviation = abs(($intake->unit_price - $avgPrice) / $avgPrice) * 100;

            if ($deviation > 20) {
                return FraudAlert::create([
                    'company_id' => $intake->company_id,
                    'alertable_type' => RawMaterialIntake::class,
                    'alertable_id' => $intake->id,
                    'type' => 'price_anomaly',
                    'severity' => $deviation > 50 ? 'critical' : 'high',
                    'description' => "Price anomaly detected for intake {$intake->intake_number}",
                    'metadata' => [
                        'intake_number' => $intake->intake_number,
                        'current_price' => $intake->unit_price,
                        'average_price_30d' => $avgPrice,
                    ],
                    'expected_value' => $avgPrice,
                    'actual_value' => $intake->unit_price,
                    'deviation_percentage' => $deviation,
                    'flagged_by' => Auth::id(),
                    'status' => 'open',
                ]);
            }
        }

        return null;
    }

    public function resolveAlert(int $alertId, string $resolution, string $status = 'resolved'): FraudAlert
    {
        $alert = FraudAlert::findOrFail($alertId);
        $alert->update([
            'status' => $status,
            'resolved_by' => Auth::id(),
            'resolved_at' => now(),
            'resolution_notes' => $resolution,
        ]);
        return $alert->fresh();
    }

    public function getOpenAlerts(): iterable
    {
        return FraudAlert::whereIn('status', ['open', 'investigating'])
            ->orderByDesc('severity')
            ->orderByDesc('created_at')
            ->with(['alertable'])
            ->get();
    }
}
