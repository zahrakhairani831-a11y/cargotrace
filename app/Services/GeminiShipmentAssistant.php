<?php

namespace App\Services;

use App\Exceptions\GeminiServiceException;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class GeminiShipmentAssistant
{
    /**
     * Generate a structured AI risk, SLA, and mitigation briefing for a shipment.
     *
     * @return array{
     *     interaction_id: ?string,
     *     model: string,
     *     analysis: array{
     *         risk_level: string,
     *         executive_summary: string,
     *         sla_assessment: string,
     *         recommended_actions: list<string>,
     *         draft_customer_update: string,
     *         suggested_resolution_note: string
     *     },
     *     usage: array<string, mixed>
     * }
     */
    public function analyzeShipment(Shipment $shipment, User $viewer): array
    {
        $shipment->loadMissing([
            'customer',
            'carrier',
            'origin',
            'destination',
            'scenario',
            'items',
            'trackingEvents',
            'exceptions',
        ]);

        $payload = [
            'model' => $this->model(),
            'system_instruction' => $this->systemInstruction($viewer),
            'input' => $this->buildShipmentPrompt($shipment, $viewer),
            'generation_config' => [
                'thinking_level' => 'medium',
            ],
            'response_format' => [
                'type' => 'text',
                'mime_type' => 'application/json',
                'schema' => $this->briefingSchema(),
            ],
        ];

        $response = $this->createInteraction($payload);
        $rawText = $this->extractOutputText($response);
        $decoded = json_decode($rawText, true);

        if (! is_array($decoded)) {
            throw new GeminiServiceException('Gemini returned an unreadable structured response.', 502);
        }

        $riskLevel = strtoupper((string) ($decoded['risk_level'] ?? 'MEDIUM'));
        if (! in_array($riskLevel, ['LOW', 'MEDIUM', 'HIGH', 'CRITICAL'], true)) {
            $riskLevel = 'MEDIUM';
        }

        $actions = array_values(array_filter(
            array_map(static fn ($item): string => trim((string) $item), (array) ($decoded['recommended_actions'] ?? [])),
            static fn (string $item): bool => $item !== ''
        ));

        return [
            'interaction_id' => $response['id'] ?? null,
            'model' => (string) ($response['model'] ?? $this->model()),
            'analysis' => [
                'risk_level' => $riskLevel,
                'executive_summary' => trim((string) ($decoded['executive_summary'] ?? '')),
                'sla_assessment' => trim((string) ($decoded['sla_assessment'] ?? '')),
                'recommended_actions' => $actions,
                'draft_customer_update' => trim((string) ($decoded['draft_customer_update'] ?? '')),
                'suggested_resolution_note' => trim((string) ($decoded['suggested_resolution_note'] ?? '')),
            ],
            'usage' => (array) ($response['usage'] ?? []),
        ];
    }

    /**
     * Ask a stateful follow-up question about a shipment using the Gemini Interactions API.
     *
     * @return array{
     *     interaction_id: ?string,
     *     model: string,
     *     answer: string,
     *     usage: array<string, mixed>
     * }
     */
    public function askFollowUp(Shipment $shipment, string $question, ?string $previousInteractionId, User $viewer): array
    {
        $shipment->loadMissing([
            'customer',
            'carrier',
            'origin',
            'destination',
            'scenario',
            'items',
            'trackingEvents',
            'exceptions',
        ]);

        $prompt = $previousInteractionId
            ? trim($question)
            : $this->buildShipmentPrompt($shipment, $viewer)."\n\nUser Question: ".trim($question);

        $payload = [
            'model' => $this->model(),
            'system_instruction' => $this->systemInstruction($viewer),
            'input' => $prompt,
            'generation_config' => [
                'thinking_level' => 'medium',
            ],
        ];

        if ($previousInteractionId !== null && $previousInteractionId !== '') {
            $payload['previous_interaction_id'] = $previousInteractionId;
        }

        $response = $this->createInteraction($payload);
        $answer = trim($this->extractOutputText($response));

        if ($answer === '') {
            throw new GeminiServiceException('Gemini returned an empty follow-up response.', 502);
        }

        return [
            'interaction_id' => $response['id'] ?? null,
            'model' => (string) ($response['model'] ?? $this->model()),
            'answer' => $answer,
            'usage' => (array) ($response['usage'] ?? []),
        ];
    }

    /**
     * Send a request to the Gemini Interactions REST endpoint.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    protected function createInteraction(array $payload): array
    {
        $apiKey = (string) config('services.gemini.api_key', '');
        if ($apiKey === '') {
            throw new GeminiServiceException(
                'Gemini API key is not configured. Add GEMINI_API_KEY to your .env file to enable AI shipment analysis.',
                503
            );
        }

        $baseUrl = rtrim((string) config('services.gemini.base_url', 'https://generativelanguage.googleapis.com/v1'), '/');
        $apiRevision = (string) config('services.gemini.api_revision', '2026-05-20');
        $connectTimeout = (int) config('services.gemini.connect_timeout', 5);
        $timeout = (int) config('services.gemini.timeout', 30);

        try {
            $response = Http::acceptJson()
                ->asJson()
                ->withHeaders([
                    'x-goog-api-key' => $apiKey,
                    'Api-Revision' => $apiRevision,
                ])
                ->connectTimeout($connectTimeout)
                ->timeout($timeout)
                ->post("{$baseUrl}/interactions", $payload);
        } catch (ConnectionException $exception) {
            throw new GeminiServiceException(
                'Unable to reach the Gemini API right now. Please check network connectivity and try again.',
                503,
                $exception
            );
        }

        if ($response->failed()) {
            $errorMessage = $response->json('error.message') ?? $response->json('message') ?? 'Gemini API request failed.';
            $statusCode = $response->status() === 429 ? 429 : ($response->clientError() ? 502 : 503);

            throw new GeminiServiceException((string) $errorMessage, $statusCode);
        }

        $data = $response->json();
        if (! is_array($data)) {
            throw new GeminiServiceException('Unexpected non-JSON response from Gemini API.', 502);
        }

        return $data;
    }

    /**
     * Extract trailing model output text from an Interaction steps timeline.
     *
     * @param  array<string, mixed>  $interaction
     */
    protected function extractOutputText(array $interaction): string
    {
        $steps = $interaction['steps'] ?? [];
        if (! is_array($steps)) {
            return '';
        }

        $chunks = [];
        foreach ($steps as $step) {
            if (! is_array($step) || ($step['type'] ?? null) !== 'model_output') {
                continue;
            }

            foreach ((array) ($step['content'] ?? []) as $contentBlock) {
                if (is_array($contentBlock) && ($contentBlock['type'] ?? null) === 'text' && isset($contentBlock['text'])) {
                    $chunks[] = (string) $contentBlock['text'];
                }
            }
        }

        return implode("\n", $chunks);
    }

    protected function model(): string
    {
        return (string) config('services.gemini.model', 'gemini-4-hydrogen');
    }

    protected function systemInstruction(User $viewer): string
    {
        $audience = ($viewer->isAdmin() || $viewer->isOperator())
            ? 'logistics operations team (admin/operator)'
            : 'cargo consignee/customer';

        return "You are CargoTrace AI Copilot, an enterprise maritime, air, and freight logistics analyst assisting a {$audience}. "
            .'Base every assessment strictly on the provided shipment telemetry, corridor SLA rules, manifest items, tracking events, and exception logs. '
            .'Do not invent external vessel schedules, customs rulings, or unrecorded checkpoints. Be concise, operational, and actionable.';
    }

    /**
     * @return array<string, mixed>
     */
    protected function briefingSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'risk_level' => [
                    'type' => 'string',
                    'enum' => ['LOW', 'MEDIUM', 'HIGH', 'CRITICAL'],
                    'description' => 'Overall shipment delay, compliance, and disruption risk level.',
                ],
                'executive_summary' => [
                    'type' => 'string',
                    'description' => '2-3 sentence summary of current shipment status, route progress, and active risks.',
                ],
                'sla_assessment' => [
                    'type' => 'string',
                    'description' => 'Assessment against the corridor delay threshold hours and target KPI.',
                ],
                'recommended_actions' => [
                    'type' => 'array',
                    'items' => ['type' => 'string'],
                    'description' => '3 to 5 concrete, prioritized next actions grounded in the shipment data.',
                ],
                'draft_customer_update' => [
                    'type' => 'string',
                    'description' => 'Clear, professional status update ready to send to the consignee.',
                ],
                'suggested_resolution_note' => [
                    'type' => 'string',
                    'description' => 'Concise operational resolution note template for open exceptions, or empty string if none are open.',
                ],
            ],
            'required' => [
                'risk_level',
                'executive_summary',
                'sla_assessment',
                'recommended_actions',
                'draft_customer_update',
                'suggested_resolution_note',
            ],
        ];
    }

    protected function buildShipmentPrompt(Shipment $shipment, User $viewer): string
    {
        $context = [
            'viewer_role' => $viewer->role,
            'shipment' => [
                'shipment_number' => $shipment->shipment_number,
                'status' => $shipment->status,
                'cargo_type' => $shipment->cargo_type,
                'total_weight_kg' => $shipment->total_weight_kg,
                'total_volume_cbm' => $shipment->total_volume_cbm,
                'expected_departure' => $shipment->expected_departure?->toIso8601String(),
                'actual_departure' => $shipment->actual_departure?->toIso8601String(),
                'expected_arrival' => $shipment->expected_arrival?->toIso8601String(),
                'current_eta' => $shipment->current_eta?->toIso8601String(),
                'actual_arrival' => $shipment->actual_arrival?->toIso8601String(),
                'is_delayed' => $shipment->is_delayed,
                'delay_hours' => $shipment->delay_hours,
                'delay_severity' => $shipment->delay_severity,
                'notes' => $shipment->notes,
            ],
            'origin' => $shipment->origin ? [
                'code' => $shipment->origin->code,
                'name' => $shipment->origin->name,
                'city' => $shipment->origin->city,
                'country' => $shipment->origin->country_name,
            ] : null,
            'destination' => $shipment->destination ? [
                'code' => $shipment->destination->code,
                'name' => $shipment->destination->name,
                'city' => $shipment->destination->city,
                'country' => $shipment->destination->country_name,
            ] : null,
            'carrier' => $shipment->carrier ? [
                'code' => $shipment->carrier->code,
                'name' => $shipment->carrier->name,
                'mode' => $shipment->carrier->mode,
            ] : null,
            'corridor_sla' => $shipment->scenario ? [
                'name' => $shipment->scenario->name,
                'route_code' => $shipment->scenario->route_code,
                'delay_threshold_hours' => $shipment->scenario->delay_threshold_hours,
                'primary_exception' => $shipment->scenario->primary_exception,
                'target_kpi' => $shipment->scenario->target_kpi,
            ] : null,
            'manifest_items' => $shipment->items->map(static fn ($item): array => [
                'description' => $item->item_description,
                'quantity' => $item->quantity,
                'hs_code' => $item->hs_code,
                'weight_kg' => $item->weight_kg,
                'volume_cbm' => $item->volume_cbm,
            ])->values()->all(),
            'tracking_events' => $shipment->trackingEvents->map(static fn ($event): array => [
                'event_type' => $event->event_type,
                'status_applied' => $event->status_applied,
                'location_name' => $event->location_name,
                'event_time' => $event->event_time?->toIso8601String(),
                'description' => $event->description,
            ])->values()->all(),
            'exceptions' => $shipment->exceptions->map(static fn ($exception): array => [
                'type' => $exception->exception_type,
                'severity' => $exception->severity,
                'status' => $exception->status,
                'root_cause' => $exception->root_cause,
                'resolution_notes' => $exception->resolution_notes,
                'reported_at' => $exception->reported_at?->toIso8601String(),
                'resolved_at' => $exception->resolved_at?->toIso8601String(),
            ])->values()->all(),
        ];

        $encoded = json_encode($context, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

        return "Analyze the following CargoTrace shipment record and provide a structured operational briefing:\n\n{$encoded}";
    }
}
