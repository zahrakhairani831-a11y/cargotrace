<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Notification;
use App\Models\ScenarioConfig;
use App\Models\Shipment;
use App\Models\ShipmentItem;
use App\Models\TrackingEvent;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ShipmentService
{
    /**
     * State Machine Transition Map
     */
    protected const ALLOWED_TRANSITIONS = [
        Shipment::STATUS_CREATED => [Shipment::STATUS_BOOKED],
        Shipment::STATUS_BOOKED => [Shipment::STATUS_PICKED_UP],
        Shipment::STATUS_PICKED_UP => [Shipment::STATUS_IN_TRANSIT],
        Shipment::STATUS_IN_TRANSIT => [Shipment::STATUS_DELIVERED],
        Shipment::STATUS_DELIVERED => [], // Terminal state
    ];

    /**
     * Check if a status transition is permitted by business rules.
     */
    public function canTransitionTo(Shipment $shipment, string $newStatus): bool
    {
        $allowed = self::ALLOWED_TRANSITIONS[$shipment->status] ?? [];
        return in_array($newStatus, $allowed, true);
    }

    /**
     * Get list of allowed next statuses for a shipment.
     */
    public function getNextAllowedStatuses(Shipment $shipment): array
    {
        return self::ALLOWED_TRANSITIONS[$shipment->status] ?? [];
    }

    /**
     * Report an exception on a shipment with audit log and customer notification.
     */
    public function reportException(Shipment $shipment, array $data, User $reporter): \App\Models\ShipmentException
    {
        return DB::transaction(function () use ($shipment, $data, $reporter) {
            $exception = \App\Models\ShipmentException::create([
                'shipment_id' => $shipment->id,
                'exception_type' => $data['exception_type'],
                'severity' => $data['severity'] ?? \App\Models\ShipmentException::SEVERITY_MEDIUM,
                'status' => \App\Models\ShipmentException::STATUS_OPEN,
                'root_cause' => $data['root_cause'],
                'reported_at' => now(),
                'created_by_id' => $reporter->id,
            ]);

            // Flag shipment as delayed if exception causes delay or is high severity
            if (($data['severity'] ?? '') === \App\Models\ShipmentException::SEVERITY_HIGH || !empty($data['delay_hours'])) {
                $additionalDelay = (int) ($data['delay_hours'] ?? 8);
                $newEta = $shipment->current_eta ? $shipment->current_eta->copy()->addHours($additionalDelay) : now()->addHours($additionalDelay);
                $newDelayHours = $shipment->delay_hours + $additionalDelay;
                
                $shipment->update([
                    'current_eta' => $newEta,
                    'is_delayed' => true,
                    'delay_hours' => $newDelayHours,
                    'delay_severity' => $this->determineDelaySeverity($newDelayHours),
                ]);
            }

            // Create tracking event for exception
            TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'event_type' => 'EXCEPTION_REPORTED',
                'status_applied' => $shipment->status,
                'event_time' => now(),
                'location_name' => $data['location_name'] ?? ($shipment->latestTrackingEvent->location_name ?? 'In Transit'),
                'description' => "Exception reported: [{$exception->exception_type}] ({$exception->severity}) - {$exception->root_cause}",
                'source' => 'OPERATOR_MANUAL',
                'created_by_id' => $reporter->id,
            ]);

            // Audit log
            AuditLog::create([
                'user_id' => $reporter->id,
                'action' => 'EXCEPTION_REPORTED',
                'auditable_type' => \App\Models\ShipmentException::class,
                'auditable_id' => $exception->id,
                'old_values' => null,
                'new_values' => [
                    'shipment_id' => $shipment->id,
                    'type' => $exception->exception_type,
                    'severity' => $exception->severity,
                ],
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'created_at' => now(),
            ]);

            // Customer notification
            Notification::create([
                'user_id' => $shipment->customer_id,
                'shipment_id' => $shipment->id,
                'title' => 'Exception Alert on Shipment ' . $shipment->shipment_number,
                'message' => "An operational issue was logged: {$exception->exception_type} ({$exception->root_cause}). Our team is monitoring resolution.",
                'type' => 'EXCEPTION_LOGGED',
                'is_read' => false,
            ]);

            return $exception;
        });
    }

    /**
     * Resolve an exception.
     */
    public function resolveException(\App\Models\ShipmentException $exception, array $data, User $resolver): \App\Models\ShipmentException
    {
        return DB::transaction(function () use ($exception, $data, $resolver) {
            $exception->update([
                'status' => \App\Models\ShipmentException::STATUS_RESOLVED,
                'resolution_notes' => $data['resolution_notes'],
                'resolved_at' => now(),
                'resolved_by_id' => $resolver->id,
            ]);

            $shipment = $exception->shipment;

            // Tracking event for resolution
            TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'event_type' => 'EXCEPTION_RESOLVED',
                'status_applied' => $shipment->status,
                'event_time' => now(),
                'location_name' => $shipment->latestTrackingEvent->location_name ?? 'In Transit',
                'description' => "Exception resolved: [{$exception->exception_type}] - {$data['resolution_notes']}",
                'source' => 'OPERATOR_MANUAL',
                'created_by_id' => $resolver->id,
            ]);

            // Audit log
            AuditLog::create([
                'user_id' => $resolver->id,
                'action' => 'EXCEPTION_RESOLVED',
                'auditable_type' => \App\Models\ShipmentException::class,
                'auditable_id' => $exception->id,
                'old_values' => ['status' => \App\Models\ShipmentException::STATUS_OPEN],
                'new_values' => [
                    'status' => \App\Models\ShipmentException::STATUS_RESOLVED,
                    'notes' => $data['resolution_notes'],
                ],
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'created_at' => now(),
            ]);

            // Customer notification
            Notification::create([
                'user_id' => $shipment->customer_id,
                'shipment_id' => $shipment->id,
                'title' => 'Exception Resolved (' . $shipment->shipment_number . ')',
                'message' => "The previous issue ({$exception->exception_type}) has been resolved: {$data['resolution_notes']}",
                'type' => 'STATUS_UPDATE',
                'is_read' => false,
            ]);

            return $exception->fresh();
        });
    }

    /**
     * Generate a unique sequential shipment tracking number.
     * Format: CT-YYYYMM-XXXX (e.g. CT-202611-0004)
     */
    public function generateShipmentNumber(): string
    {
        $prefix = 'CT-' . now()->format('Ym') . '-';
        $latest = Shipment::where('shipment_number', 'like', "{$prefix}%")
            ->orderBy('id', 'desc')
            ->value('shipment_number');

        if ($latest) {
            $lastSequence = (int) substr($latest, -4);
            $nextSequence = str_pad($lastSequence + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $nextSequence = '0001';
        }

        return $prefix . $nextSequence;
    }

    /**
     * Create a new shipment with related items and initial tracking history.
     */
    public function createShipment(array $data, User $creator): Shipment
    {
        return DB::transaction(function () use ($data, $creator) {
            $shipmentNumber = $this->generateShipmentNumber();
            $expectedDeparture = Carbon::parse($data['expected_departure']);
            $expectedArrival = Carbon::parse($data['expected_arrival']);
            $currentEta = isset($data['current_eta']) ? Carbon::parse($data['current_eta']) : $expectedArrival->copy();

            $scenario = ScenarioConfig::findOrFail($data['scenario_id']);

            // Calculate initial delay metrics
            $isDelayed = false;
            $delayHours = 0;
            $delaySeverity = 'NONE';

            if ($currentEta->gt($expectedArrival)) {
                $delayHours = (int) $expectedArrival->diffInHours($currentEta);
                $isDelayed = $delayHours >= $scenario->delay_threshold_hours;

                if ($delayHours > 0) {
                    $delaySeverity = $this->determineDelaySeverity($delayHours);
                }
            }

            $shipment = Shipment::create([
                'shipment_number' => $shipmentNumber,
                'customer_id' => $data['customer_id'],
                'carrier_id' => $data['carrier_id'],
                'origin_id' => $data['origin_id'],
                'destination_id' => $data['destination_id'],
                'scenario_id' => $scenario->id,
                'status' => Shipment::STATUS_CREATED,
                'cargo_type' => $data['cargo_type'],
                'total_weight_kg' => $data['total_weight_kg'] ?? 0,
                'total_volume_cbm' => $data['total_volume_cbm'] ?? 0,
                'expected_departure' => $expectedDeparture,
                'expected_arrival' => $expectedArrival,
                'current_eta' => $currentEta,
                'is_delayed' => $isDelayed,
                'delay_hours' => $delayHours,
                'delay_severity' => $delaySeverity,
                'notes' => $data['notes'] ?? null,
            ]);

            // Create items if provided
            if (!empty($data['items']) && is_array($data['items'])) {
                foreach ($data['items'] as $item) {
                    if (!empty($item['item_description'])) {
                        ShipmentItem::create([
                            'shipment_id' => $shipment->id,
                            'item_description' => $item['item_description'],
                            'quantity' => $item['quantity'] ?? 1,
                            'weight_kg' => $item['weight_kg'] ?? 0,
                            'volume_cbm' => $item['volume_cbm'] ?? 0,
                            'hs_code' => $item['hs_code'] ?? null,
                        ]);
                    }
                }
            }

            // Create initial tracking event
            TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'event_type' => 'SHIPMENT_CREATED',
                'status_applied' => Shipment::STATUS_CREATED,
                'event_time' => now(),
                'location_name' => $shipment->origin->city . ', ' . $shipment->origin->country_name,
                'latitude' => $shipment->origin->latitude,
                'longitude' => $shipment->origin->longitude,
                'description' => 'Shipment booking created under ' . $scenario->name . ' configuration.',
                'source' => 'OPERATOR_MANUAL',
                'created_by_id' => $creator->id,
            ]);

            // Audit log
            AuditLog::create([
                'user_id' => $creator->id,
                'action' => 'SHIPMENT_CREATED',
                'auditable_type' => Shipment::class,
                'auditable_id' => $shipment->id,
                'old_values' => null,
                'new_values' => [
                    'shipment_number' => $shipment->shipment_number,
                    'status' => $shipment->status,
                    'scenario' => $scenario->scenario_key,
                ],
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'created_at' => now(),
            ]);

            // Notify customer
            Notification::create([
                'user_id' => $shipment->customer_id,
                'shipment_id' => $shipment->id,
                'title' => 'New Shipment Registered (' . $shipment->shipment_number . ')',
                'message' => 'Your shipment from ' . $shipment->origin->city . ' to ' . $shipment->destination->city . ' has been registered.',
                'type' => 'STATUS_UPDATE',
                'is_read' => false,
            ]);

            return $shipment;
        });
    }

    /**
     * Transition a shipment to a new lifecycle status with validation and event tracking.
     */
    public function transitionStatus(Shipment $shipment, string $newStatus, array $trackingData, User $actor): Shipment
    {
        if (!$this->canTransitionTo($shipment, $newStatus)) {
            throw ValidationException::withMessages([
                'status' => [
                    "Invalid status transition from {$shipment->status} to {$newStatus}. Allowed transitions: " .
                    implode(', ', self::ALLOWED_TRANSITIONS[$shipment->status] ?? ['None (Terminal State)'])
                ]
            ]);
        }

        return DB::transaction(function () use ($shipment, $newStatus, $trackingData, $actor) {
            $oldStatus = $shipment->status;
            $updates = ['status' => $newStatus];

            if ($newStatus === Shipment::STATUS_PICKED_UP && !$shipment->actual_departure) {
                $updates['actual_departure'] = now();
            }

            if ($newStatus === Shipment::STATUS_DELIVERED && !$shipment->actual_arrival) {
                $updates['actual_arrival'] = now();
            }

            $shipment->update($updates);

            // Record immutable tracking event
            TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'event_type' => $trackingData['event_type'] ?? 'STATUS_UPDATE',
                'status_applied' => $newStatus,
                'event_time' => isset($trackingData['event_time']) ? Carbon::parse($trackingData['event_time']) : now(),
                'location_name' => $trackingData['location_name'] ?? $shipment->origin->city,
                'latitude' => $trackingData['latitude'] ?? null,
                'longitude' => $trackingData['longitude'] ?? null,
                'description' => $trackingData['description'] ?? "Status updated from {$oldStatus} to {$newStatus}.",
                'source' => $trackingData['source'] ?? 'OPERATOR_MANUAL',
                'created_by_id' => $actor->id,
            ]);

            // Record audit log
            AuditLog::create([
                'user_id' => $actor->id,
                'action' => 'STATUS_TRANSITION',
                'auditable_type' => Shipment::class,
                'auditable_id' => $shipment->id,
                'old_values' => ['status' => $oldStatus],
                'new_values' => ['status' => $newStatus],
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'created_at' => now(),
            ]);

            // Notify customer
            Notification::create([
                'user_id' => $shipment->customer_id,
                'shipment_id' => $shipment->id,
                'title' => 'Shipment Status Update (' . $shipment->shipment_number . ')',
                'message' => "Your shipment is now: {$newStatus}. Location: " . ($trackingData['location_name'] ?? 'In transit'),
                'type' => 'STATUS_UPDATE',
                'is_read' => false,
            ]);

            return $shipment->fresh();
        });
    }

    /**
     * Determine delay severity level based on duration.
     * Rules from brief: 0-6 hours: LOW; >6-24 hours: MEDIUM; >24 hours: HIGH.
     */
    public function determineDelaySeverity(int $delayHours): string
    {
        if ($delayHours <= 0) {
            return 'NONE';
        }
        if ($delayHours <= 6) {
            return 'LOW';
        }
        if ($delayHours <= 24) {
            return 'MEDIUM';
        }
        return 'HIGH';
    }
}
