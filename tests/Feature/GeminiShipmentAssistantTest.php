<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\ScenarioConfig;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GeminiShipmentAssistantTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.gemini.api_key' => 'test-gemini-key',
            'services.gemini.base_url' => 'https://generativelanguage.googleapis.com/v1',
            'services.gemini.model' => 'gemini-4-hydrogen',
            'services.gemini.api_revision' => '2026-05-20',
        ]);
    }

    public function test_operator_can_generate_structured_gemini_briefing_for_shipment(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'generativelanguage.googleapis.com/v1/interactions' => Http::response([
                'id' => 'inter_briefing_001',
                'model' => 'gemini-4-hydrogen',
                'status' => 'completed',
                'steps' => [
                    [
                        'index' => 0,
                        'type' => 'model_output',
                        'content' => [
                            [
                                'type' => 'text',
                                'text' => json_encode([
                                    'risk_level' => 'HIGH',
                                    'executive_summary' => 'Shipment is delayed by 16 hours due to port congestion at Singapore.',
                                    'sla_assessment' => 'Exceeds the 12-hour corridor SLA threshold.',
                                    'recommended_actions' => [
                                        'Confirm revised berth slot with carrier.',
                                        'Send proactive delay notice to consignee.',
                                    ],
                                    'draft_customer_update' => 'Dear customer, your shipment is currently delayed by 16 hours due to port congestion.',
                                    'suggested_resolution_note' => 'Carrier confirmed priority berth allocation; ETA stabilized.',
                                ]),
                            ],
                        ],
                    ],
                ],
                'usage' => [
                    'total_tokens' => 240,
                ],
            ]),
        ]);

        $operator = User::factory()->create(['role' => 'operator']);
        $customer = User::factory()->create(['role' => 'customer']);
        $shipment = $this->makeShipment($customer);

        ShipmentException::create([
            'shipment_id' => $shipment->id,
            'exception_type' => ShipmentException::TYPE_PORT_CONGESTION,
            'severity' => ShipmentException::SEVERITY_HIGH,
            'status' => ShipmentException::STATUS_OPEN,
            'root_cause' => 'Berth congestion at transshipment terminal',
            'reported_at' => now(),
            'created_by_id' => $operator->id,
        ]);

        $response = $this->actingAs($operator)->postJson("/shipments/{$shipment->id}/ai-briefing");

        $response->assertOk()
            ->assertJsonPath('data.interaction_id', 'inter_briefing_001')
            ->assertJsonPath('data.model', 'gemini-4-hydrogen')
            ->assertJsonPath('data.analysis.risk_level', 'HIGH')
            ->assertJsonCount(2, 'data.analysis.recommended_actions');

        Http::assertSent(function (Request $request) use ($shipment): bool {
            $body = $request->data();

            return $request->url() === 'https://generativelanguage.googleapis.com/v1/interactions'
                && $request->hasHeader('x-goog-api-key', 'test-gemini-key')
                && $request->hasHeader('Api-Revision', '2026-05-20')
                && ($body['model'] ?? null) === 'gemini-4-hydrogen'
                && ($body['response_format']['mime_type'] ?? null) === 'application/json'
                && is_string($body['system_instruction'] ?? null)
                && str_contains((string) ($body['input'] ?? ''), $shipment->shipment_number);
        });
    }

    public function test_customer_can_analyze_own_shipment_but_cannot_access_other_customer_shipment(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'generativelanguage.googleapis.com/v1/interactions' => Http::response([
                'id' => 'inter_customer_001',
                'model' => 'gemini-4-hydrogen',
                'steps' => [
                    [
                        'type' => 'model_output',
                        'content' => [
                            [
                                'type' => 'text',
                                'text' => json_encode([
                                    'risk_level' => 'LOW',
                                    'executive_summary' => 'Shipment is on schedule.',
                                    'sla_assessment' => 'Within corridor SLA.',
                                    'recommended_actions' => ['Monitor next terminal scan.'],
                                    'draft_customer_update' => 'Your cargo is moving on schedule.',
                                    'suggested_resolution_note' => '',
                                ]),
                            ],
                        ],
                    ],
                ],
            ]),
        ]);

        $owner = User::factory()->create(['role' => 'customer']);
        $otherCustomer = User::factory()->create(['role' => 'customer']);
        $shipment = $this->makeShipment($owner, 'CT-OWN-0001');
        $otherShipment = $this->makeShipment($otherCustomer, 'CT-OTHER-0002');

        $this->actingAs($owner)
            ->postJson("/shipments/{$shipment->id}/ai-briefing")
            ->assertOk()
            ->assertJsonPath('data.analysis.risk_level', 'LOW');

        $this->actingAs($owner)
            ->postJson("/shipments/{$otherShipment->id}/ai-briefing")
            ->assertForbidden();

        $token = $this->tokenFor($owner);
        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson("/api/shipments/{$otherShipment->id}/ai-briefing")
            ->assertNotFound();
    }

    public function test_stateful_follow_up_sends_previous_interaction_id_and_validates_question(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'generativelanguage.googleapis.com/v1/interactions' => Http::response([
                'id' => 'inter_followup_002',
                'model' => 'gemini-4-hydrogen',
                'steps' => [
                    [
                        'type' => 'model_output',
                        'content' => [
                            [
                                'type' => 'text',
                                'text' => 'Verify the commercial invoice, packing list, and certificate of origin before port arrival.',
                            ],
                        ],
                    ],
                ],
            ]),
        ]);

        $operator = User::factory()->create(['role' => 'operator']);
        $shipment = $this->makeShipment(User::factory()->create(['role' => 'customer']));
        $token = $this->tokenFor($operator);

        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson("/api/shipments/{$shipment->id}/ai-follow-up", ['question' => 'hi'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('question');

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson("/api/shipments/{$shipment->id}/ai-follow-up", [
                'question' => 'Which customs documents should we verify prior to arrival?',
                'previous_interaction_id' => 'inter_briefing_001',
            ]);

        $response->assertOk()
            ->assertJsonPath('data.interaction_id', 'inter_followup_002')
            ->assertJsonPath('data.answer', 'Verify the commercial invoice, packing list, and certificate of origin before port arrival.');

        Http::assertSent(function (Request $request): bool {
            $body = $request->data();

            return ($body['previous_interaction_id'] ?? null) === 'inter_briefing_001'
                && is_string($body['system_instruction'] ?? null)
                && ($body['input'] ?? null) === 'Which customs documents should we verify prior to arrival?';
        });
    }

    public function test_missing_api_key_returns_service_unavailable_without_http_request(): void
    {
        Http::preventStrayRequests();
        config(['services.gemini.api_key' => '']);

        $operator = User::factory()->create(['role' => 'operator']);
        $shipment = $this->makeShipment(User::factory()->create(['role' => 'customer']));

        $this->actingAs($operator)
            ->postJson("/shipments/{$shipment->id}/ai-briefing")
            ->assertStatus(503)
            ->assertJsonPath('message', 'Gemini API key is not configured. Add GEMINI_API_KEY to your .env file to enable AI shipment analysis.');

        Http::assertNothingSent();
    }

    public function test_gemini_connection_failure_returns_service_unavailable(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::failedConnection(),
        ]);

        $operator = User::factory()->create(['role' => 'operator']);
        $shipment = $this->makeShipment(User::factory()->create(['role' => 'customer']));

        $this->actingAs($operator)
            ->postJson("/shipments/{$shipment->id}/ai-briefing")
            ->assertStatus(503);
    }

    private function tokenFor(User $user): string
    {
        return $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertCreated()->json('data.token');
    }

    private function makeShipment(User $customer, string $number = 'CT-GEMINI-0001'): Shipment
    {
        $carrier = Carrier::create(['code' => uniqid('CAR-'), 'name' => 'Pacific Freight', 'mode' => 'OCEAN']);
        $origin = Location::create(['code' => uniqid('ORG-'), 'name' => 'Tanjung Priok', 'city' => 'Jakarta', 'country_code' => 'ID', 'country_name' => 'Indonesia', 'latitude' => -6.1, 'longitude' => 106.9]);
        $destination = Location::create(['code' => uniqid('DST-'), 'name' => 'PSA Singapore', 'city' => 'Singapore', 'country_code' => 'SG', 'country_name' => 'Singapore', 'latitude' => 1.3, 'longitude' => 103.8]);
        $scenario = ScenarioConfig::create(['scenario_key' => uniqid('SCN-'), 'name' => 'Asia-SG Express', 'route_code' => 'ID-SG', 'route_description' => 'Jakarta to Singapore feeder', 'delay_threshold_hours' => 12, 'primary_exception' => 'PORT_CONGESTION', 'target_kpi' => '95% OTP']);

        return Shipment::create([
            'shipment_number' => $number,
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_id' => $origin->id,
            'destination_id' => $destination->id,
            'scenario_id' => $scenario->id,
            'status' => Shipment::STATUS_IN_TRANSIT,
            'cargo_type' => 'Medical Diagnostics',
            'total_weight_kg' => 500,
            'total_volume_cbm' => 5,
            'expected_departure' => now()->subDay(),
            'expected_arrival' => now()->addDays(2),
            'current_eta' => now()->addDays(2)->addHours(16),
            'is_delayed' => true,
            'delay_hours' => 16,
            'delay_severity' => 'MEDIUM',
        ]);
    }
}
