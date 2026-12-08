<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TrackingController extends Controller
{
    public function index(Request $request): View
    {
        return $this->globalMap($request);
    }

    public function globalMap(Request $request): View
    {
        $user = Auth::user();

        $baseQuery = Shipment::with([
            'origin',
            'destination',
            'latestTrackingEvent',
            'carrier',
            'scenario',
            'exceptions'
        ]);

        if ($user->isCustomer()) {
            $baseQuery->where('customer_id', $user->id);
        }

        $allShipments = $baseQuery->get();

        // Calculate KPI Counts for Map Header
        $totalCount = $allShipments->count();
        $inTransitCount = $allShipments->whereIn('status', [Shipment::STATUS_IN_TRANSIT, Shipment::STATUS_PICKED_UP])->count();
        $delayedCount = $allShipments->where('is_delayed', true)->count();
        $exceptionsCount = $allShipments->filter(fn($s) => $s->exceptions->where('status', '!=', ShipmentException::STATUS_RESOLVED)->count() > 0)->count();
        $deliveredCount = $allShipments->where('status', Shipment::STATUS_DELIVERED)->count();

        // Mode breakdown
        $oceanCount = $allShipments->filter(fn($s) => $s->carrier && $s->carrier->mode === 'OCEAN')->count();
        $airCount = $allShipments->filter(fn($s) => $s->carrier && $s->carrier->mode === 'AIR')->count();
        $landCount = $allShipments->filter(fn($s) => $s->carrier && in_array($s->carrier->mode, ['LAND', 'MULTIMODAL']))->count();

        return view('tracking.global-map', compact(
            'allShipments',
            'totalCount',
            'inTransitCount',
            'delayedCount',
            'exceptionsCount',
            'deliveredCount',
            'oceanCount',
            'airCount',
            'landCount'
        ));
    }
}
