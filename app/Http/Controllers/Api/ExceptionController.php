<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Services\ShipmentService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExceptionController extends Controller
{
    public function index(Request $request)
    {
        $query = ShipmentException::with('shipment');
        if ($request->user()->isCustomer()) {
            $query->whereHas('shipment', fn ($shipments) => $shipments->where('customer_id', $request->user()->id));
        }
        foreach (['status', 'severity', 'exception_type'] as $filter) {
            if ($request->filled($filter)) {
                $query->where($filter, $request->input($filter));
            }
        }

        return response()->json($query->latest('reported_at')->paginate(min($request->integer('per_page', 15), 100)));
    }

    public function store(Request $request, ShipmentService $shipmentService)
    {
        abort_unless(in_array($request->user()->role, ['admin', 'operator'], true), 403);
        $data = $request->validate([
            'shipment_id' => ['required', 'exists:shipments,id'],
            'exception_type' => ['required', Rule::in([ShipmentException::TYPE_CUSTOMS_HOLD, ShipmentException::TYPE_WEATHER_DELAY, ShipmentException::TYPE_PORT_CONGESTION, ShipmentException::TYPE_DAMAGED, ShipmentException::TYPE_MISROUTED, ShipmentException::TYPE_DOCUMENTATION_ISSUE])],
            'severity' => ['required', Rule::in([ShipmentException::SEVERITY_LOW, ShipmentException::SEVERITY_MEDIUM, ShipmentException::SEVERITY_HIGH])],
            'root_cause' => ['required', 'string', 'max:1000'], 'delay_hours' => ['nullable', 'integer', 'min:0'], 'location_name' => ['nullable', 'string', 'max:255'],
        ]);
        $exception = $shipmentService->reportException(Shipment::findOrFail($data['shipment_id']), $data, $request->user());

        return response()->json(['data' => $exception->load('shipment')], 201);
    }

    public function show(Request $request, ShipmentException $exception)
    {
        abort_unless(! $request->user()->isCustomer() || $exception->shipment->customer_id === $request->user()->id, 403);

        return response()->json(['data' => $exception->load('shipment')]);
    }

    public function update(Request $request, ShipmentException $exception)
    {
        abort_unless(in_array($request->user()->role, ['admin', 'operator'], true), 403);
        $data = $request->validate(['severity' => ['sometimes', Rule::in(['LOW', 'MEDIUM', 'HIGH'])], 'status' => ['sometimes', Rule::in(['OPEN', 'INVESTIGATING'])], 'root_cause' => ['sometimes', 'string', 'max:1000']]);
        $exception->update($data);

        return response()->json(['data' => $exception->fresh()]);
    }

    public function resolve(Request $request, ShipmentException $exception, ShipmentService $shipmentService)
    {
        abort_unless(in_array($request->user()->role, ['admin', 'operator'], true), 403);
        $data = $request->validate(['resolution_notes' => ['required', 'string', 'max:1000']]);

        return response()->json(['data' => $shipmentService->resolveException($exception, $data, $request->user())]);
    }

    public function destroy(Request $request, ShipmentException $exception)
    {
        abort_unless($request->user()->isAdmin(), 403);
        $exception->delete();

        return response()->json([], 204);
    }
}
