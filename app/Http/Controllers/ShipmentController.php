<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\ScenarioConfig;
use App\Models\Shipment;
use App\Models\User;
use App\Services\ShipmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ShipmentController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', Rule::in(Shipment::VALID_STATUSES)],
            'scenario_id' => ['nullable', 'integer', 'exists:scenario_configs,id'],
            'carrier_id' => ['nullable', 'integer', 'exists:carriers,id'],
            'origin_id' => ['nullable', 'integer', 'exists:locations,id'],
            'destination_id' => ['nullable', 'integer', 'exists:locations,id'],
            'delayed' => ['nullable', 'boolean'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'sort' => ['nullable', Rule::in(['created_at', 'shipment_number', 'status', 'current_eta', 'expected_arrival'])],
            'direction' => ['nullable', Rule::in(['asc', 'desc'])],
        ]);
        $user = Auth::user();
        $query = Shipment::with(['customer', 'carrier', 'origin', 'destination', 'scenario']);

        if ($user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        // Search & Filter (Required by UAS brief)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('shipment_number', 'like', "%{$search}%")
                    ->orWhere('cargo_type', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        foreach (['carrier_id', 'origin_id', 'destination_id'] as $filter) {
            if ($request->filled($filter)) {
                $query->where($filter, $request->integer($filter));
            }
        }

        if ($request->filled('from')) {
            $query->whereDate('expected_departure', '>=', $request->date('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('expected_arrival', '<=', $request->date('to'));
        }

        if ($request->filled('scenario_id')) {
            $query->where('scenario_id', $request->input('scenario_id'));
        }

        if ($request->filled('delayed')) {
            $query->where('is_delayed', $request->boolean('delayed'));
        }

        $sortOptions = ['created_at', 'shipment_number', 'status', 'current_eta', 'expected_arrival'];
        $sort = in_array($request->input('sort'), $sortOptions, true) ? $request->input('sort') : 'created_at';
        $direction = $request->input('direction') === 'asc' ? 'asc' : 'desc';
        $shipments = $query->orderBy($sort, $direction)->paginate(10)->withQueryString();
        $scenarios = ScenarioConfig::where('is_active', true)->get();
        $carriers = Carrier::where('is_active', true)->get();
        $locations = Location::where('is_active', true)->orderBy('city')->get();

        return view('shipments.index', compact('shipments', 'scenarios', 'carriers', 'locations'));
    }

    public function create(): View
    {
        $this->authorize('create', Shipment::class);

        $customers = User::where('role', 'customer')->get();
        $carriers = Carrier::where('is_active', true)->get();
        $locations = Location::all();
        $scenarios = ScenarioConfig::where('is_active', true)->get();

        return view('shipments.create', compact('customers', 'carriers', 'locations', 'scenarios'));
    }

    public function store(Request $request, ShipmentService $shipmentService): RedirectResponse
    {
        $this->authorize('create', Shipment::class);

        $validated = $request->validate([
            'customer_id' => 'required|exists:users,id',
            'carrier_id' => 'required|exists:carriers,id',
            'origin_id' => 'required|exists:locations,id|different:destination_id',
            'destination_id' => 'required|exists:locations,id',
            'scenario_id' => 'required|exists:scenario_configs,id',
            'cargo_type' => 'required|string|max:255',
            'total_weight_kg' => 'required|numeric|min:0.1',
            'total_volume_cbm' => 'required|numeric|min:0.01',
            'expected_departure' => 'required|date',
            'expected_arrival' => 'required|date|after:expected_departure',
            'current_eta' => 'nullable|date',
            'notes' => 'nullable|string|max:1000',
            'items' => 'nullable|array',
            'items.*.item_description' => 'required_with:items|string|max:255',
            'items.*.quantity' => 'required_with:items|integer|min:1',
            'items.*.weight_kg' => 'nullable|numeric|min:0',
            'items.*.volume_cbm' => 'nullable|numeric|min:0',
            'items.*.hs_code' => 'nullable|string|max:30',
        ]);

        $shipment = $shipmentService->createShipment($validated, $request->user());

        return redirect()->route('shipments.show', $shipment)->with('success', "Shipment {$shipment->shipment_number} has been successfully registered!");
    }

    public function show(Shipment $shipment, ShipmentService $shipmentService): View
    {
        // Enforce policy: Customer can only view their own shipment
        $this->authorize('view', $shipment);

        $shipment->load([
            'customer',
            'carrier',
            'origin',
            'destination',
            'scenario',
            'items',
            'trackingEvents.createdBy',
            'exceptions.createdBy',
            'exceptions.resolvedBy',
        ]);

        $allowedTransitions = $shipmentService->getNextAllowedStatuses($shipment);

        return view('shipments.show', compact('shipment', 'allowedTransitions'));
    }

    public function transition(Request $request, Shipment $shipment, ShipmentService $shipmentService): RedirectResponse
    {
        $this->authorize('addTracking', $shipment);

        $validated = $request->validate([
            'status' => 'required|string|in:'.implode(',', Shipment::VALID_STATUSES),
            'event_type' => 'required|string|max:100',
            'location_name' => 'required|string|max:255',
            'latitude' => 'nullable|required_with:longitude|numeric|between:-90,90',
            'longitude' => 'nullable|required_with:latitude|numeric|between:-180,180',
            'description' => 'nullable|string|max:1000',
            'event_time' => 'nullable|date',
        ]);

        $shipmentService->transitionStatus($shipment, $validated['status'], $validated, $request->user());

        return redirect()->route('shipments.show', $shipment)->with('success', "Shipment status updated to {$validated['status']}.");
    }
}
