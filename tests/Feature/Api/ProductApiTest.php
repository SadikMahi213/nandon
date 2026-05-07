<?php

namespace Tests\Feature\Api;

use App\Models\Product;
use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $company = Company::factory()->create();
        $this->user = User::factory()->create([
            'company_id' => $company->id,
        ]);
    }

    public function test_can_list_products(): void
    {
        Product::factory()->count(5)->create([
            'company_id' => $this->user->company_id,
        ]);

        $response = $this->actingAs($this->user)
            ->getJson('/api/v1/products');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => [
                '*' => ['id', 'name', 'sku', 'unit_price'],
            ],
        ]);
    }

    public function test_can_show_product(): void
    {
        $product = Product::factory()->create([
            'company_id' => $this->user->company_id,
        ]);

        $response = $this->actingAs($this->user)
            ->getJson("/api/v1/products/{$product->id}");

        $response->assertStatus(200);
        $response->assertJson(['id' => $product->id]);
    }
}
