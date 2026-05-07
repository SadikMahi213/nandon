<?php

namespace Tests\Feature\Filament;

use App\Models\User;
use App\Models\Company;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserResourceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $company = Company::factory()->create();
        $this->user = User::factory()->create([
            'company_id' => $company->id,
        ]);
        $this->user->assignRole('super_admin');
    }

    public function test_can_access_user_list(): void
    {
        $response = $this->actingAs($this->user)
            ->get('/admin/users');

        $response->assertStatus(200);
    }

    public function test_can_access_create_user(): void
    {
        $response = $this->actingAs($this->user)
            ->get('/admin/users/create');

        $response->assertStatus(200);
    }
}
