<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Services\ShipmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ExceptionController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $query = ShipmentException::with(['shipment.carrier', 'shipment.scenario', 'createdBy', 'resolvedBy']);

        if ($user->isCustomer()) {
            $query->whereHas('shipment', function ($q) use ($user) {
                $q->where('customer_id', $user->id);
            });
        }

        if ($request->filled('type')) {
            $query->where('exception_type', $request->input('type'));
        }

        if ($request->filled('severity')) {
            $query->where('severity', $request->input('severity'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $exceptions = $query->latest('reported_at')->paginate(10)->withQueryString();

        // Get active shipments for modal exception reporting (Admin / Operator only)
        $shipments = [];
        if ($user->isAdmin() || $user->isOperator()) {
            $shipments = Shipment::where('status', '!=', Shipment::STATUS_DELIVERED)->latest()->get();
        }

        return view('exceptions.index', compact('exceptions', 'shipments'));
    }

    public function store(Request $request, ShipmentService $shipmentService): RedirectResponse
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isOperator()) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'shipment_id' => 'required|exists:shipments,id',
            'exception_type' => 'required|string|in:' . implode(',', [
                ShipmentException::TYPE_CUSTOMS_HOLD,
                ShipmentException::TYPE_WEATHER_DELAY,
                ShipmentException::TYPE_PORT_CONGESTION,
                ShipmentException::TYPE_DAMAGED,
                ShipmentException::TYPE_MISROUTED,
                ShipmentException::TYPE_DOCUMENTATION_ISSUE,
            ]),
            'severity' => 'required|string|in:' . implode(',', [
                ShipmentException::SEVERITY_LOW,
                ShipmentException::SEVERITY_MEDIUM,
                ShipmentException::SEVERITY_HIGH,
            ]),
            'root_cause' => 'required|string|max:1000',
            'delay_hours' => 'nullable|integer|min:0',
            'location_name' => 'nullable|string|max:255',
        ]);

        $shipment = Shipment::findOrFail($validated['shipment_id']);
        $shipmentService->reportException($shipment, $validated, $user);

        return back()->with('success', "Exception reported for Shipment {$shipment->shipment_number}.");
    }

    public function resolve(Request $request, ShipmentException $exception, ShipmentService $shipmentService): RedirectResponse
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isOperator()) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'resolution_notes' => 'required|string|max:1000',
        ]);

        $shipmentService->resolveException($exception, $validated, $user);

        return back()->with('success', "Exception marked as RESOLVED.");
    }
}
