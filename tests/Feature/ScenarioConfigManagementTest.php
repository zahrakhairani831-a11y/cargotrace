<?php

namespace Tests\Feature;

use App\Models\ScenarioConfig;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScenarioConfigManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_and_update_a_delay_scenario(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('role', 'admin')->firstOrFail();
        $data = [
            'scenario_key' => 'SCENARIO_D', 'name' => 'Asia to East Africa', 'route_code' => 'SEA-AFR',
            'route_description' => 'Indian Ocean corridor', 'delay_threshold_hours' => 30,
            'primary_exception' => 'PORT_CONGESTION', 'target_kpi' => 'On-time delivery rate', 'description' => 'Extended demo route', 'is_active' => '1',
        ];

        $this->actingAs($admin)->post('/scenarios', $data)->assertRedirect();
        $scenario = ScenarioConfig::where('scenario_key', 'SCENARIO_D')->firstOrFail();
        $this->actingAs($admin)->patch("/scenarios/{$scenario->id}", [...$data, 'delay_threshold_hours' => 36])->assertRedirect();

        $this->assertSame(36, $scenario->fresh()->delay_threshold_hours);
    }

    public function test_operator_cannot_manage_scenario_configuration(): void
    {
        $this->seed(DatabaseSeeder::class);
        $operator = User::where('role', 'operator')->firstOrFail();
        $scenario = ScenarioConfig::firstOrFail();

        $this->actingAs($operator)->patch("/scenarios/{$scenario->id}", [
            'name' => $scenario->name, 'route_code' => $scenario->route_code, 'route_description' => $scenario->route_description,
            'delay_threshold_hours' => 12, 'primary_exception' => 'CUSTOMS_HOLD', 'target_kpi' => 'On-time delivery',
        ])->assertForbidden();
    }

    public function test_scenario_in_use_cannot_be_deleted(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('role', 'admin')->firstOrFail();
        $scenario = ScenarioConfig::whereHas('shipments')->firstOrFail();

        $this->actingAs($admin)->delete("/scenarios/{$scenario->id}")->assertSessionHasErrors('scenario');
        $this->assertDatabaseHas('scenario_configs', ['id' => $scenario->id]);
    }
}
