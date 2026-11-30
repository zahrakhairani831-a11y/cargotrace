<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Services\ShipmentService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ShipmentController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'status' => ['sometimes', Rule::in(Shipment::VALID_STATUSES)], 'carrier_id' => ['sometimes', 'integer', 'exists:carriers,id'],
            'origin_id' => ['sometimes', 'integer', 'exists:locations,id'], 'destination_id' => ['sometimes', 'integer', 'exists:locations,id'],
            'delayed' => ['sometimes', 'boolean'], 'from' => ['sometimes', 'date'], 'to' => ['sometimes', 'date', 'after_or_equal:from'],
            'search' => ['sometimes', 'string', 'max:120'], 'sort' => ['sometimes', Rule::in(['created_at', 'shipment_number', 'status', 'current_eta', 'expected_arrival'])],
            'direction' => ['sometimes', Rule::in(['asc', 'desc'])], 'per_page' => ['sometimes', 'integer', 'between:1,100'],
        ]);
        $query = Shipment::with(['carrier', 'origin', 'destination', 'scenario']);
        if ($request->user()->isCustomer()) {
            $query->where('customer_id', $request->user()->id);
        }

        $query->when($request->filled('status'), fn ($builder) => $builder->where('status', $request->string('status')))
            ->when($request->filled('carrier_id'), fn ($builder) => $builder->where('carrier_id', $request->integer('carrier_id')))
            ->when($request->filled('origin_id'), fn ($builder) => $builder->where('origin_id', $request->integer('origin_id')))
            ->when($request->filled('destination_id'), fn ($builder) => $builder->where('destination_id', $request->integer('destination_id')))
            ->when($request->filled('delayed'), fn ($builder) => $builder->where('is_delayed', $request->boolean('delayed')))
            ->when($request->filled('from'), fn ($builder) => $builder->whereDate('expected_departure', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($builder) => $builder->whereDate('expected_arrival', '<=', $request->date('to')));

        if ($request->filled('search')) {
            $term = $request->string('search')->toString();
            $query->where(fn ($builder) => $builder->where('shipment_number', 'like', "%{$term}%")->orWhere('cargo_type', 'like', "%{$term}%"));
        }

        $sortable = ['created_at', 'shipment_number', 'status', 'current_eta', 'expected_arrival'];
        $sort = in_array($request->input('sort'), $sortable, true) ? $request->input('sort') : 'created_at';
        $direction = $request->input('direction') === 'asc' ? 'asc' : 'desc';

        return response()->json($query->orderBy($sort, $direction)->paginate($request->integer('per_page', 15))->withQueryString());
    }

    public function store(Request $request, ShipmentService $shipmentService)
    {
        abort_unless($request->user()->isAdmin() || $request->user()->isOperator(), 403);
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:users,id'], 'carrier_id' => ['required', 'exists:carriers,id'],
            'origin_id' => ['required', 'exists:locations,id', 'different:destination_id'], 'destination_id' => ['required', 'exists:locations,id'],
            'scenario_id' => ['required', 'exists:scenario_configs,id'], 'cargo_type' => ['required', 'string', 'max:255'],
            'total_weight_kg' => ['required', 'numeric', 'min:0.1'], 'total_volume_cbm' => ['required', 'numeric', 'min:0.01'],
            'expected_departure' => ['required', 'date'], 'expected_arrival' => ['required', 'date', 'after:expected_departure'],
            'current_eta' => ['nullable', 'date'], 'notes' => ['nullable', 'string', 'max:1000'],
        ]);
        $shipment = $shipmentService->createShipment($validated, $request->user())->load(['carrier', 'origin', 'destination', 'scenario']);

        return response()->json(['data' => $shipment], 201);
    }

    public function show(Request $request, Shipment $shipment)
    {
        abort_unless(! $request->user()->isCustomer() || $shipment->customer_id === $request->user()->id, 404);

        return response()->json(['data' => $shipment->load(['carrier', 'origin', 'destination', 'scenario', 'items', 'trackingEvents', 'exceptions'])]);
    }

    public function update(Request $request, Shipment $shipment)
    {
        abort_unless($request->user()->isAdmin() || $request->user()->isOperator(), 403);
        $validated = $request->validate([
            'carrier_id' => ['sometimes', 'exists:carriers,id'], 'origin_id' => ['sometimes', 'exists:locations,id'],
            'destination_id' => ['sometimes', 'exists:locations,id'], 'scenario_id' => ['sometimes', 'exists:scenario_configs,id'],
            'cargo_type' => ['sometimes', 'string', 'max:255'], 'expected_departure' => ['sometimes', 'date'],
            'expected_arrival' => ['sometimes', 'date'], 'notes' => ['nullable', 'string', 'max:1000'],
        ]);
        $shipment->update($validated);

        return response()->json(['data' => $shipment->fresh()->load(['carrier', 'origin', 'destination', 'scenario'])]);
    }

    public function destroy(Request $request, Shipment $shipment)
    {
        abort_unless($request->user()->isAdmin(), 403);
        $shipment->delete();

        return response()->json([], 204);
    }

    public function tracking(Request $request, Shipment $shipment)
    {
        abort_unless(! $request->user()->isCustomer() || $shipment->customer_id === $request->user()->id, 404);

        return response()->json(['data' => $shipment->trackingEvents()->orderBy('event_time')->get()]);
    }

    public function transition(Request $request, Shipment $shipment, ShipmentService $shipmentService)
    {
        abort_unless($request->user()->isAdmin() || $request->user()->isOperator(), 403);
        $validated = $request->validate([
            'status' => ['required', Rule::in(Shipment::VALID_STATUSES)], 'event_type' => ['required', 'string', 'max:100'],
            'location_name' => ['required', 'string', 'max:255'], 'latitude' => ['nullable', 'required_with:longitude', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'required_with:latitude', 'numeric', 'between:-180,180'], 'description' => ['nullable', 'string', 'max:1000'], 'event_time' => ['nullable', 'date'],
        ]);
        $result = $shipmentService->transitionStatus($shipment, $validated['status'], $validated, $request->user());

        return response()->json(['data' => $result->load(['trackingEvents', 'carrier', 'origin', 'destination'])]);
    }
}
