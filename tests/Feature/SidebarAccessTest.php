<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SidebarAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_does_not_see_administration_sidebar_links(): void
    {
        $this->seed(DatabaseSeeder::class);
        $customer = User::where('role', 'customer')->firstOrFail();

        $response = $this->actingAs($customer)->get('/dashboard');

        $response->assertOk();
        $response->assertDontSee('Administration (Administrasi)');
        $response->assertDontSee(route('carriers.index'), false);
        $response->assertDontSee(route('locations.index'), false);
        $response->assertDontSee(route('warehouses.index'), false);
        $response->assertDontSee(route('users.index'), false);
        $response->assertDontSee(route('audit-logs.index'), false);
    }

    public function test_operator_sees_ops_links_but_not_admin_only_links(): void
    {
        $this->seed(DatabaseSeeder::class);
        $operator = User::where('role', 'operator')->firstOrFail();

        $response = $this->actingAs($operator)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Administration (Administrasi)');
        $response->assertSee(route('carriers.index'), false);
        $response->assertSee(route('locations.index'), false);
        $response->assertSee(route('warehouses.index'), false);
        $response->assertDontSee(route('users.index'), false);
        $response->assertDontSee(route('audit-logs.index'), false);
    }

    public function test_admin_sees_all_administration_sidebar_links(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('role', 'admin')->firstOrFail();

        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertOk();
        $response->assertSee(route('carriers.index'), false);
        $response->assertSee(route('locations.index'), false);
        $response->assertSee(route('warehouses.index'), false);
        $response->assertSee(route('users.index'), false);
        $response->assertSee(route('audit-logs.index'), false);
    }
}
