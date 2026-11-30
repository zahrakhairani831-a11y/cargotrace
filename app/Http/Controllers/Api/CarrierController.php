<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Carrier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CarrierController extends Controller
{
    public function index()
    {
        return response()->json(['data' => Carrier::withCount('shipments')->orderBy('name')->paginate(25)]);
    }

    public function store(Request $request)
    {
        abort_unless(in_array($request->user()->role, ['admin', 'operator'], true), 403);
        $data = $request->validate(['code' => ['required', 'string', 'max:50', 'unique:carriers,code'], 'name' => ['required', 'string', 'max:255'], 'mode' => ['required', Rule::in(['OCEAN', 'AIR', 'LAND', 'MULTIMODAL'])], 'contact_email' => ['nullable', 'email'], 'contact_phone' => ['nullable', 'string', 'max:50'], 'tracking_url_template' => ['nullable', 'url'], 'is_active' => ['sometimes', 'boolean']]);

        return response()->json(['data' => Carrier::create($data)], 201);
    }

    public function show(Carrier $carrier)
    {
        return response()->json(['data' => $carrier->loadCount('shipments')]);
    }

    public function update(Request $request, Carrier $carrier)
    {
        abort_unless(in_array($request->user()->role, ['admin', 'operator'], true), 403);
        $data = $request->validate(['code' => ['sometimes', 'string', 'max:50', Rule::unique('carriers')->ignore($carrier)], 'name' => ['sometimes', 'string', 'max:255'], 'mode' => ['sometimes', Rule::in(['OCEAN', 'AIR', 'LAND', 'MULTIMODAL'])], 'contact_email' => ['nullable', 'email'], 'contact_phone' => ['nullable', 'string', 'max:50'], 'tracking_url_template' => ['nullable', 'url'], 'is_active' => ['sometimes', 'boolean']]);
        $carrier->update($data);

        return response()->json(['data' => $carrier->fresh()]);
    }

    public function destroy(Request $request, Carrier $carrier)
    {
        abort_unless($request->user()->isAdmin(), 403);
        abort_if($carrier->shipments()->exists(), 409, 'Carrier masih digunakan oleh pengiriman.');
        $carrier->delete();

        return response()->json([], 204);
    }
}
