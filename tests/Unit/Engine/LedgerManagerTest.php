<?php

namespace Tests\Unit\Engine;

use App\Engine\Ledger\LedgerManager;
use App\Engine\Ledger\Drivers\DatabaseLedgerDriver;
use App\Models\Product;
use App\Models\Company;
use App\Models\User;
use App\Models\InventoryLedger;
use App\Modules\Shared\Exceptions\InvalidStockMovementException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LedgerManagerTest extends TestCase
{
    use RefreshDatabase;

    private LedgerManager $ledgerManager;
    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();
        $this->ledgerManager = new LedgerManager(new DatabaseLedgerDriver());
        
        $company = Company::factory()->create();
        $this->product = Product::factory()->create([
            'company_id' => $company->id,
            'current_stock' => 100,
            'minimum_stock' => 10,
        ]);
    }

    public function test_records_inbound_movement(): void
    {
        $ledger = $this->ledgerManager->driver()->record([
            'product_id' => $this->product->id,
            'movement_type' => 'in',
            'quantity' => 50,
            'unit_price' => 10,
            'total_price' => 500,
            'stock_before' => 100,
            'voucher_type' => 'purchase',
            'voucher_number' => 'TEST-001',
            'created_by' => 1,
        ]);

        $this->assertInstanceOf(InventoryLedger::class, $ledger);
        $this->assertEquals(150, $ledger->stock_after);
        $this->product->refresh();
        $this->assertEquals(150, $this->product->current_stock);
    }

    public function test_records_outbound_movement(): void
    {
        $ledger = $this->ledgerManager->driver()->record([
            'product_id' => $this->product->id,
            'movement_type' => 'out',
            'quantity' => 30,
            'unit_price' => 10,
            'total_price' => 300,
            'stock_before' => 100,
            'voucher_type' => 'sale',
            'voucher_number' => 'TEST-002',
            'created_by' => 1,
        ]);

        $this->assertEquals(70, $ledger->stock_after);
        $this->product->refresh();
        $this->assertEquals(70, $this->product->current_stock);
    }

    public function test_prevents_negative_stock(): void
    {
        $this->expectException(InvalidStockMovementException::class);

        $this->ledgerManager->driver()->record([
            'product_id' => $this->product->id,
            'movement_type' => 'out',
            'quantity' => 999,
            'unit_price' => 10,
            'total_price' => 9990,
            'stock_before' => 100,
            'voucher_type' => 'sale',
            'voucher_number' => 'TEST-003',
            'created_by' => 1,
        ]);
    }

    public function test_reverses_entry(): void
    {
        $original = $this->ledgerManager->driver()->record([
            'product_id' => $this->product->id,
            'movement_type' => 'out',
            'quantity' => 30,
            'unit_price' => 10,
            'total_price' => 300,
            'stock_before' => 100,
            'stock_after' => 70,
            'voucher_type' => 'sale',
            'voucher_number' => 'TEST-004',
            'created_by' => 1,
        ]);

        $reversal = $this->ledgerManager->reverseEntry($original->id);

        $this->assertEquals('in', $reversal->movement_type);
        $this->assertEquals(30, $reversal->quantity);
        $this->product->refresh();
        $this->assertEquals(100, $this->product->current_stock);
    }
}
