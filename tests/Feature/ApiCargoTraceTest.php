<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\ScenarioConfig;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ApiCargoTraceTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_issues_bearer_token_and_logout_revokes_it(): void
    {
        $user = User::factory()->create(['email' => 'operator@example.com', 'role' => 'operator']);
        $response = $this->postJson('/api/auth/login', ['email' => $user->email, 'password' => 'password', 'device_name' => 'UAS Postman']);
        $response->assertCreated()->assertJsonPath('data.token_type', 'Bearer');
        $token = $response->json('data.token');

        $this->withHeader('Authorization', "Bearer {$token}")->getJson('/api/auth/me')->assertOk()->assertJsonPath('data.role', 'operator');
        $this->withHeader('Authorization', "Bearer {$token}")->postJson('/api/auth/logout')->assertOk();
        $this->withHeader('Authorization', "Bearer {$token}")->getJson('/api/auth/me')->assertUnauthorized();
    }

    public function test_api_rejects_requests_without_a_token(): void
    {
        $this->getJson('/api/shipments')->assertUnauthorized();
    }

    public function test_customer_can_only_list_and_view_owned_shipments(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $otherCustomer = User::factory()->create(['role' => 'customer']);
        $shipment = $this->makeShipment($customer);
        $otherShipment = $this->makeShipment($otherCustomer, 'CT-OTHER-0001');
        $token = $this->tokenFor($customer);

        $this->withHeader('Authorization', "Bearer {$token}")->getJson('/api/shipments')->assertOk()->assertJsonCount(1, 'data');
        $this->withHeader('Authorization', "Bearer {$token}")->getJson("/api/shipments/{$otherShipment->id}")->assertNotFound();
        $this->withHeader('Authorization', "Bearer {$token}")->getJson("/api/shipments/{$shipment->id}/tracking")->assertOk();
    }

    public function test_operator_can_transition_status_and_invalid_transition_is_rejected(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $shipment = $this->makeShipment(User::factory()->create(['role' => 'customer']));
        $token = $this->tokenFor($operator);
        $payload = ['status' => Shipment::STATUS_BOOKED, 'event_type' => 'BOOKING_CONFIRMED', 'location_name' => 'Jakarta'];

        $this->withHeader('Authorization', "Bearer {$token}")->postJson("/api/shipments/{$shipment->id}/transition", $payload)->assertOk();
        $this->assertDatabaseHas('tracking_events', ['shipment_id' => $shipment->id, 'status_applied' => Shipment::STATUS_BOOKED]);

        $this->withHeader('Authorization', "Bearer {$token}")->postJson("/api/shipments/{$shipment->id}/transition", ['status' => Shipment::STATUS_DELIVERED, 'event_type' => 'DELIVERED', 'location_name' => 'Rotterdam'])->assertUnprocessable();
    }

    public function test_geocode_endpoint_returns_attributed_openstreetmap_results(): void
    {
        Http::fake([
            'nominatim.openstreetmap.org/*' => Http::response([['display_name' => 'Jakarta, Indonesia', 'lat' => '-6.2', 'lon' => '106.8', 'type' => 'city']]),
        ]);
        $token = $this->tokenFor(User::factory()->create(['role' => 'operator']));

        $this->withHeader('Authorization', "Bearer {$token}")->getJson('/api/geocode?q=Jakarta')->assertOk()
            ->assertJsonPath('provider', 'OpenStreetMap Nominatim')
            ->assertJsonPath('data.0.latitude', -6.2);
    }

    public function test_operator_can_create_and_update_shipment_and_admin_can_delete_it(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $source = $this->makeShipment($customer);
        $operatorToken = $this->tokenFor(User::factory()->create(['role' => 'operator']));
        $createResponse = $this->withHeader('Authorization', "Bearer {$operatorToken}")->postJson('/api/shipments', [
            'customer_id' => $customer->id, 'carrier_id' => $source->carrier_id, 'origin_id' => $source->origin_id,
            'destination_id' => $source->destination_id, 'scenario_id' => $source->scenario_id,
            'cargo_type' => 'API cargo', 'total_weight_kg' => 10, 'total_volume_cbm' => 1,
            'expected_departure' => now()->addDay()->toDateTimeString(), 'expected_arrival' => now()->addDays(5)->toDateTimeString(),
        ])->assertCreated();
        $shipmentId = $createResponse->json('data.id');

        $this->withHeader('Authorization', "Bearer {$operatorToken}")->putJson("/api/shipments/{$shipmentId}", ['notes' => 'Updated through API'])
            ->assertOk()->assertJsonPath('data.notes', 'Updated through API');

        $adminToken = $this->tokenFor(User::factory()->create(['role' => 'admin']));
        $this->withHeader('Authorization', "Bearer {$adminToken}")->deleteJson("/api/shipments/{$shipmentId}")->assertNoContent();
        $this->assertSoftDeleted('shipments', ['id' => $shipmentId]);
    }

    public function test_shipment_filter_validation_rejects_unapproved_sort_fields(): void
    {
        $token = $this->tokenFor(User::factory()->create(['role' => 'operator']));
        $this->withHeader('Authorization', "Bearer {$token}")->getJson('/api/shipments?sort=password')->assertUnprocessable()->assertJsonValidationErrors('sort');
    }

    private function tokenFor(User $user): string
    {
        return $this->postJson('/api/auth/login', ['email' => $user->email, 'password' => 'password'])->assertCreated()->json('data.token');
    }

    private function makeShipment(User $customer, string $number = 'CT-TEST-0001'): Shipment
    {
        $carrier = Carrier::create(['code' => uniqid('CAR-'), 'name' => 'Test Carrier', 'mode' => 'OCEAN']);
        $origin = Location::create(['code' => uniqid('ORG-'), 'name' => 'Origin', 'city' => 'Jakarta', 'country_code' => 'ID', 'country_name' => 'Indonesia', 'latitude' => -6.2, 'longitude' => 106.8]);
        $destination = Location::create(['code' => uniqid('DST-'), 'name' => 'Destination', 'city' => 'Singapore', 'country_code' => 'SG', 'country_name' => 'Singapore', 'latitude' => 1.3, 'longitude' => 103.8]);
        $scenario = ScenarioConfig::create(['scenario_key' => uniqid('TEST'), 'name' => 'Test Scenario', 'route_code' => 'TEST', 'route_description' => 'Test route', 'delay_threshold_hours' => 12, 'primary_exception' => 'WEATHER_DELAY', 'target_kpi' => 'On-time rate']);

        return Shipment::create(['shipment_number' => $number, 'customer_id' => $customer->id, 'carrier_id' => $carrier->id, 'origin_id' => $origin->id, 'destination_id' => $destination->id, 'scenario_id' => $scenario->id, 'status' => Shipment::STATUS_CREATED, 'cargo_type' => 'Test cargo', 'total_weight_kg' => 2, 'total_volume_cbm' => 1, 'expected_departure' => now(), 'expected_arrival' => now()->addDays(4), 'current_eta' => now()->addDays(4)]);
    }
}
