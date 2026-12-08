<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\ScenarioConfig;
use App\Models\Shipment;
use App\Models\ShipmentException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $query = Shipment::with(['customer', 'carrier', 'origin', 'destination', 'scenario', 'exceptions']);

        if ($user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        $allShipments = $query->get();

        $totalConsignments = $allShipments->count();
        $onTimeCount = $allShipments->where('is_delayed', false)->count();
        $delayedCount = $allShipments->where('is_delayed', true)->count();
        $deliveredCount = $allShipments->where('status', Shipment::STATUS_DELIVERED)->count();
        $onTimeRate = $totalConsignments > 0 ? round(($onTimeCount / $totalConsignments) * 100, 1) : 100;

        // Carrier Performance
        $customerShipmentScope = fn ($query) => $query->when($user->isCustomer(), fn ($shipments) => $shipments->where('customer_id', $user->id));
        $carriers = Carrier::withCount(['shipments' => $customerShipmentScope, 'shipments as delayed_count' => function ($q) use ($user) {
            if ($user->isCustomer()) {
                $q->where('customer_id', $user->id);
            }
            $q->where('is_delayed', true);
        }])->get();

        // Scenario Adherence
        $scenarios = ScenarioConfig::withCount(['shipments' => $customerShipmentScope, 'shipments as delayed_count' => function ($q) use ($user) {
            if ($user->isCustomer()) {
                $q->where('customer_id', $user->id);
            }
            $q->where('is_delayed', true);
        }])->get();

        // Exception breakdown
        $exceptionsByType = ShipmentException::selectRaw('exception_type, count(*) as count')
            ->when($user->isCustomer(), fn ($query) => $query->whereHas('shipment', fn ($shipments) => $shipments->where('customer_id', $user->id)))
            ->groupBy('exception_type')
            ->pluck('count', 'exception_type');

        return view('reports.index', compact(
            'allShipments',
            'totalConsignments',
            'onTimeRate',
            'delayedCount',
            'deliveredCount',
            'carriers',
            'scenarios',
            'exceptionsByType'
        ));
    }
}
