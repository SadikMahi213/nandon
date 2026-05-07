<?php

namespace Tests\Unit\Modules;

use App\Models\ProcessingBatch;
use App\Models\Product;
use App\Models\Company;
use App\Models\FraudAlert;
use App\Modules\FraudDetection\Services\FraudDetectionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FraudDetectionServiceTest extends TestCase
{
    use RefreshDatabase;

    private FraudDetectionService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new FraudDetectionService();
    }

    public function test_detects_abnormal_low_yield(): void
    {
        $company = Company::factory()->create();
        $product = Product::factory()->create(['company_id' => $company->id]);

        $batch = ProcessingBatch::factory()->create([
            'company_id' => $company->id,
            'product_id' => $product->id,
            'input_quantity' => 100,
            'output_quantity' => 30,
            'status' => 'completed',
        ]);

        $alert = $this->service->analyzeYield($batch);

        $this->assertNotNull($alert);
        $this->assertEquals('abnormal_yield', $alert->type);
        $this->assertEquals('open', $alert->status);
        $this->assertLessThan(60, $batch->calculateYield());
    }

    public function test_does_not_alert_on_normal_yield(): void
    {
        $company = Company::factory()->create();
        $product = Product::factory()->create(['company_id' => $company->id]);

        $batch = ProcessingBatch::factory()->create([
            'company_id' => $company->id,
            'product_id' => $product->id,
            'input_quantity' => 100,
            'output_quantity' => 75,
            'status' => 'completed',
        ]);

        $alert = $this->service->analyzeYield($batch);

        $this->assertNull($alert);
    }
}
