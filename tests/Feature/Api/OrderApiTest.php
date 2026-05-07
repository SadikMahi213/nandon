<?php

namespace Tests\Feature\Api;

use App\Models\Product;
use App\Models\Customer;
use App\Models\Company;
use App\Models\Warehouse;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderApiTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Customer $customer;
    private Warehouse $warehouse;
    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();
        $company = Company::factory()->create();
        $this->user = User::factory()->create([
            'company_id' => $company->id,
        ]);
        $this->customer = Customer::factory()->create(['company_id' => $company->id]);
        $this->warehouse = Warehouse::factory()->create(['company_id' => $company->id]);
        $this->product = Product::factory()->create([
            'company_id' => $company->id,
            'current_stock' => 100,
            'unit_price' => 50,
        ]);
    }

    public function test_can_create_order(): void
    {
        $response = $this->actingAs($this->user)
            ->postJson('/api/v1/orders', [
                'customer_id' => $this->customer->id,
                'warehouse_id' => $this->warehouse->id,
                'items' => [
                    [
                        'product_id' => $this->product->id,
                        'quantity' => 10,
                        'unit_price' => 50,
                    ],
                ],
            ]);

        $response->assertStatus(201);
        $response->assertJsonStructure([
            'order_number',
            'total',
            'items' => [
                '*' => ['product_id', 'quantity', 'unit_price'],
            ],
        ]);
    }

    public function test_validates_required_fields(): void
    {
        $response = $this->actingAs($this->user)
            ->postJson('/api/v1/orders', []);

        $response->assertStatus(422);
    }
}
