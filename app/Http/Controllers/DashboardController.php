<?php

namespace App\Http\Controllers;

use App\Models\ScenarioConfig;
use App\Models\Shipment;
use App\Models\ShipmentException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the main operational dashboard.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();

        // Base query partitioned by tenancy / authorization
        $shipmentsQuery = Shipment::query()->with(['customer', 'carrier', 'origin', 'destination', 'scenario']);

        if ($user->isCustomer()) {
            $shipmentsQuery->where('customer_id', $user->id);
        }

        // Metrics derived directly from real database records (no fake/static numbers)
        $totalShipments = (clone $shipmentsQuery)->count();
        $inTransitCount = (clone $shipmentsQuery)->where('status', Shipment::STATUS_IN_TRANSIT)->count();
        $deliveredCount = (clone $shipmentsQuery)->where('status', Shipment::STATUS_DELIVERED)->count();
        $delayedCount = (clone $shipmentsQuery)->where('is_delayed', true)->count();

        // Exceptions query
        $exceptionsQuery = ShipmentException::query();
        if ($user->isCustomer()) {
            $exceptionsQuery->whereHas('shipment', function ($q) use ($user) {
                $q->where('customer_id', $user->id);
            });
        }
        $openExceptionsCount = (clone $exceptionsQuery)->where('status', '!=', ShipmentException::STATUS_RESOLVED)->count();
        $onTimeRate = $totalShipments > 0
            ? round((($totalShipments - $delayedCount) / $totalShipments) * 100, 1)
            : 0;

        $exceptionDistribution = (clone $exceptionsQuery)
            ->where('status', '!=', ShipmentException::STATUS_RESOLVED)
            ->selectRaw('exception_type, COUNT(*) as exception_count')
            ->groupBy('exception_type')
            ->pluck('exception_count', 'exception_type');

        $shipmentVolumeByCarrier = (clone $shipmentsQuery)
            ->select('carrier_id')
            ->selectRaw('COUNT(*) as shipment_count')
            ->groupBy('carrier_id')
            ->with('carrier:id,name')
            ->get()
            ->map(fn (Shipment $shipment): array => [
                'carrier' => $shipment->carrier?->name ?? 'Unknown carrier',
                'shipments' => (int) $shipment->shipment_count,
            ]);

        // Recent shipments for table
        $recentShipments = (clone $shipmentsQuery)->latest()->take(6)->get();

        // Scenario performance analysis (Required by UAS brief)
        $scenarios = ScenarioConfig::query()->where('is_active', true)->withCount([
            'shipments' => function ($query) use ($user) {
                if ($user->isCustomer()) {
                    $query->where('customer_id', $user->id);
                }
            },
            'shipments as delayed_shipments_count' => function ($query) use ($user) {
                if ($user->isCustomer()) {
                    $query->where('customer_id', $user->id);
                }

                $query->where('is_delayed', true);
            },
            'shipments as delivered_shipments_count' => function ($query) use ($user) {
                if ($user->isCustomer()) {
                    $query->where('customer_id', $user->id);
                }

                $query->where('status', Shipment::STATUS_DELIVERED);
            },
        ])->get();

        // Status distribution for Chart.js
        $statusDistribution = [
            'CREATED' => (clone $shipmentsQuery)->where('status', Shipment::STATUS_CREATED)->count(),
            'BOOKED' => (clone $shipmentsQuery)->where('status', Shipment::STATUS_BOOKED)->count(),
            'PICKED_UP' => (clone $shipmentsQuery)->where('status', Shipment::STATUS_PICKED_UP)->count(),
            'IN_TRANSIT' => $inTransitCount,
            'DELIVERED' => $deliveredCount,
        ];

        return view('dashboard', compact(
            'totalShipments',
            'inTransitCount',
            'deliveredCount',
            'delayedCount',
            'openExceptionsCount',
            'onTimeRate',
            'exceptionDistribution',
            'shipmentVolumeByCarrier',
            'recentShipments',
            'scenarios',
            'statusDistribution'
        ));
    }
}
