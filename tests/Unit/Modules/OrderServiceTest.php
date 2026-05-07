<?php

namespace Tests\Unit\Modules;

use App\Models\Order;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Company;
use App\Models\Warehouse;
use App\Models\User;
use App\Modules\Order\Repositories\OrderRepository;
use App\Modules\Order\Services\OrderService;
use App\Engine\Stock\StockManager;
use App\Modules\Shared\Exceptions\InsufficientStockException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderServiceTest extends TestCase
{
    use RefreshDatabase;

    private OrderService $orderService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->orderService = new OrderService(
            new OrderRepository(),
            new StockManager()
        );
    }

    public function test_creates_order_and_deducts_stock(): void
    {
        $company = Company::factory()->create();
        $customer = Customer::factory()->create(['company_id' => $company->id]);
        $warehouse = Warehouse::factory()->create(['company_id' => $company->id]);
        $product = Product::factory()->create([
            'company_id' => $company->id,
            'current_stock' => 100,
            'unit_price' => 50,
        ]);

        $order = $this->orderService->createOrder([
            'customer_id' => $customer->id,
            'warehouse_id' => $warehouse->id,
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 10,
                    'unit_price' => 50,
                    'discount' => 0,
                ],
            ],
        ]);

        $this->assertInstanceOf(Order::class, $order);
        $this->assertEquals('pending', $order->status);
        $this->assertEquals(500, $order->total);
    }

    public function test_fails_on_insufficient_stock(): void
    {
        $this->expectException(InsufficientStockException::class);

        $company = Company::factory()->create();
        $customer = Customer::factory()->create(['company_id' => $company->id]);
        $warehouse = Warehouse::factory()->create(['company_id' => $company->id]);
        $product = Product::factory()->create([
            'company_id' => $company->id,
            'current_stock' => 5,
        ]);

        $this->orderService->createOrder([
            'customer_id' => $customer->id,
            'warehouse_id' => $warehouse->id,
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 100,
                    'unit_price' => 50,
                    'discount' => 0,
                ],
            ],
        ]);
    }
}
