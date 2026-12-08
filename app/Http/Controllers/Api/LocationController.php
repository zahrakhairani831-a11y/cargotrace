<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LocationController extends Controller
{
    public function index()
    {
        return response()->json(['data' => Location::orderBy('city')->paginate(50)]);
    }

    public function store(Request $request)
    {
        abort_unless(in_array($request->user()->role, ['admin', 'operator'], true), 403);
        $data = $request->validate(['code' => ['required', 'string', 'max:20', 'unique:locations,code'], 'name' => ['required', 'string', 'max:255'], 'city' => ['required', 'string', 'max:255'], 'country_code' => ['required', 'string', 'max:5'], 'country_name' => ['required', 'string', 'max:255'], 'latitude' => ['required', 'numeric', 'between:-90,90'], 'longitude' => ['required', 'numeric', 'between:-180,180'], 'timezone' => ['sometimes', 'string', 'max:50'], 'is_active' => ['sometimes', 'boolean']]);

        return response()->json(['data' => Location::create($data)], 201);
    }

    public function show(Location $location)
    {
        return response()->json(['data' => $location]);
    }

    public function update(Request $request, Location $location)
    {
        abort_unless(in_array($request->user()->role, ['admin', 'operator'], true), 403);
        $data = $request->validate(['code' => ['sometimes', 'string', 'max:20', Rule::unique('locations')->ignore($location)], 'name' => ['sometimes', 'string'], 'city' => ['sometimes', 'string'], 'country_code' => ['sometimes', 'string', 'max:5'], 'country_name' => ['sometimes', 'string'], 'latitude' => ['sometimes', 'numeric', 'between:-90,90'], 'longitude' => ['sometimes', 'numeric', 'between:-180,180'], 'timezone' => ['sometimes', 'string', 'max:50'], 'is_active' => ['sometimes', 'boolean']]);
        $location->update($data);

        return response()->json(['data' => $location->fresh()]);
    }

    public function destroy(Request $request, Location $location)
    {
        abort_unless($request->user()->isAdmin(), 403);
        abort_if($location->originShipments()->exists() || $location->destinationShipments()->exists(), 409, 'Lokasi masih digunakan oleh pengiriman.');
        $location->delete();

        return response()->json([], 204);
    }
}
