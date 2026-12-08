<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeaOnlyRoutingTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_carriers_are_strictly_ocean_mode(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertGreaterThan(0, Carrier::count());
        $this->assertSame(0, Carrier::where('mode', '!=', Carrier::MODE_OCEAN)->count());
    }

    public function test_web_carrier_creation_rejects_non_ocean_modes(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('role', 'admin')->firstOrFail();

        foreach (['AIR', 'LAND', 'MULTIMODAL'] as $invalidMode) {
            $this->actingAs($admin)
                ->post('/carriers', [
                    'code' => 'TEST-' . $invalidMode,
                    'name' => 'Test ' . $invalidMode,
                    'mode' => $invalidMode,
                ])
                ->assertSessionHasErrors('mode');
        }

        $this->actingAs($admin)
            ->post('/carriers', [
                'code' => 'TEST-SEA',
                'name' => 'Test Sea Line',
                'mode' => Carrier::MODE_OCEAN,
            ])
            ->assertRedirect(route('carriers.index'));

        $this->assertDatabaseHas('carriers', [
            'code' => 'TEST-SEA',
            'mode' => Carrier::MODE_OCEAN,
        ]);
    }

    public function test_api_carrier_creation_rejects_non_ocean_modes(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $token = $this->postJson('/api/auth/login', [
            'email' => $operator->email,
            'password' => 'password',
        ])->assertCreated()->json('data.token');

        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/carriers', [
                'code' => 'AIR-LINE',
                'name' => 'Air Line',
                'mode' => 'AIR',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('mode');

        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/carriers', [
                'code' => 'SEA-LINE',
                'name' => 'Sea Line',
                'mode' => Carrier::MODE_OCEAN,
            ])
            ->assertCreated()
            ->assertJsonPath('data.mode', Carrier::MODE_OCEAN);
    }

    public function test_global_map_displays_sea_only_mode_and_maritime_lanes(): void
    {
        $this->seed(DatabaseSeeder::class);
        $operator = User::where('role', 'operator')->firstOrFail();

        $response = $this->actingAs($operator)->get('/global-map');

        $response->assertOk();
        $response->assertSee('Jalur Laut Only (OCEAN:');
        $response->assertSee('getSeaWaypoints');
        $response->assertDontSee('mode-btn-AIR');
        $response->assertDontSee('mode-btn-LAND');
    }
}
