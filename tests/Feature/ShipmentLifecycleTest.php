<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\ScenarioConfig;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShipmentLifecycleTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $operator;
    protected User $customer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        $this->admin = User::where('role', 'admin')->first();
        $this->operator = User::where('role', 'operator')->first();
        $this->customer = User::where('role', 'customer')->first();
    }

    public function test_operator_can_view_shipments_list(): void
    {
        $response = $this->actingAs($this->operator)->get('/shipments');
        $response->assertStatus(200);
        $response->assertSee('CT-2026');
    }

    public function test_customer_only_sees_their_own_shipment(): void
    {
        $response = $this->actingAs($this->customer)->get('/shipments');
        $response->assertStatus(200);
        $response->assertSee('CT-2026'); // Budi owns shipment 1
    }

    public function test_operator_can_create_new_shipment(): void
    {
        $origin = Location::where('code', 'IDTPP')->first();
        $dest = Location::where('code', 'SGSIN')->first();
        $carrier = Carrier::first();
        $scenario = ScenarioConfig::first();

        $response = $this->actingAs($this->operator)->post('/shipments', [
            'customer_id' => $this->customer->id,
            'carrier_id' => $carrier->id,
            'origin_id' => $origin->id,
            'destination_id' => $dest->id,
            'scenario_id' => $scenario->id,
            'cargo_type' => 'Medical Cold Chain Diagnostics',
            'total_weight_kg' => 450.5,
            'total_volume_cbm' => 4.2,
            'expected_departure' => now()->format('Y-m-d H:i:s'),
            'expected_arrival' => now()->addDays(3)->format('Y-m-d H:i:s'),
            'notes' => 'Handle with utmost care.',
            'items' => [
                [
                    'item_description' => 'Reagent Test Kits Type A',
                    'quantity' => 100,
                    'weight_kg' => 450.5,
                    'volume_cbm' => 4.2,
                    'hs_code' => '3822.00',
                ]
            ],
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('shipments', [
            'cargo_type' => 'Medical Cold Chain Diagnostics',
            'status' => Shipment::STATUS_CREATED,
        ]);
    }

    public function test_operator_can_transition_shipment_status(): void
    {
        $shipment = Shipment::where('status', Shipment::STATUS_CREATED)->first();

        if (!$shipment) {
            $shipment = Shipment::first();
            $shipment->update(['status' => Shipment::STATUS_CREATED]);
        }

        $response = $this->actingAs($this->operator)->post("/shipments/{$shipment->id}/transition", [
            'status' => Shipment::STATUS_BOOKED,
            'event_type' => 'BOOKING_CONFIRMED',
            'location_name' => 'Jakarta Central Logistics Office',
            'description' => 'Slot confirmed on container vessel.',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertEquals(Shipment::STATUS_BOOKED, $shipment->fresh()->status);
    }

    public function test_customer_cannot_transition_shipment_status(): void
    {
        $shipment = Shipment::first();

        $response = $this->actingAs($this->customer)->post("/shipments/{$shipment->id}/transition", [
            'status' => Shipment::STATUS_DELIVERED,
            'event_type' => 'DELIVERED',
            'location_name' => 'Destination Port',
        ]);

        $response->assertStatus(403);
    }

    public function test_operator_can_report_and_resolve_exception(): void
    {
        $origin = Location::where('code', 'IDTPP')->first();
        $dest = Location::where('code', 'NLRTM')->first();
        $carrier = Carrier::first();
        $scenario = ScenarioConfig::first();

        $shipment = Shipment::create([
            'shipment_number' => 'CT-202611-9999',
            'customer_id' => $this->customer->id,
            'carrier_id' => $carrier->id,
            'origin_id' => $origin->id,
            'destination_id' => $dest->id,
            'scenario_id' => $scenario->id,
            'status' => Shipment::STATUS_IN_TRANSIT,
            'cargo_type' => 'Test Cargo for Exception Handling',
            'total_weight_kg' => 1000,
            'total_volume_cbm' => 10,
            'expected_departure' => now(),
            'expected_arrival' => now()->addDays(10),
            'current_eta' => now()->addDays(10),
        ]);

        // 1. Report Exception
        $reportResponse = $this->actingAs($this->operator)->post('/exceptions', [
            'shipment_id' => $shipment->id,
            'exception_type' => ShipmentException::TYPE_WEATHER_DELAY,
            'severity' => ShipmentException::SEVERITY_HIGH,
            'root_cause' => 'Typhoon alert causing 24h reroute in Pacific Sea',
            'delay_hours' => 24,
            'location_name' => 'Philippine Sea Transit',
        ]);

        $reportResponse->assertSessionHasNoErrors();

        $exception = ShipmentException::where('shipment_id', $shipment->id)->first();
        $this->assertNotNull($exception);
        $this->assertEquals(ShipmentException::STATUS_OPEN, $exception->status);

        // 2. Resolve Exception
        $resolveResponse = $this->actingAs($this->operator)->patch("/exceptions/{$exception->id}/resolve", [
            'resolution_notes' => 'Vessel bypassed typhoon area safely and resumed voyage at increased speed.',
        ]);

        $resolveResponse->assertSessionHasNoErrors();
        $this->assertEquals(ShipmentException::STATUS_RESOLVED, $exception->fresh()->status);
    }
}
