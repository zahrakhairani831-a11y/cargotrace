<?php

namespace App\Http\Controllers;

use App\Models\ScenarioConfig;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ScenarioController extends Controller
{
    public function index(): View
    {
        $scenarios = ScenarioConfig::withCount([
            'shipments',
            'shipments as delayed_count' => function ($q) {
                $q->where('is_delayed', true);
            },
            'shipments as delivered_count' => function ($q) {
                $q->where('status', 'DELIVERED');
            },
        ])->get();

        return view('scenarios.index', compact('scenarios'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'scenario_key' => ['required', 'string', 'max:20', 'unique:scenario_configs,scenario_key'],
            'name' => ['required', 'string', 'max:255'], 'route_code' => ['required', 'string', 'max:50', 'unique:scenario_configs,route_code'],
            'route_description' => ['required', 'string', 'max:255'], 'delay_threshold_hours' => ['required', 'integer', 'min:1', 'max:720'],
            'primary_exception' => ['required', Rule::in(['CUSTOMS_HOLD', 'WEATHER_DELAY', 'PORT_CONGESTION', 'DAMAGED', 'MISROUTED', 'DOCUMENTATION_ISSUE'])],
            'target_kpi' => ['required', 'string', 'max:255'], 'description' => ['nullable', 'string', 'max:1000'],
        ]);
        $data['is_active'] = $request->boolean('is_active');
        ScenarioConfig::create($data);

        return back()->with('success', 'Konfigurasi skenario berhasil ditambahkan.');
    }

    public function update(Request $request, ScenarioConfig $scenario): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'], 'route_code' => ['required', 'string', 'max:50', Rule::unique('scenario_configs')->ignore($scenario)],
            'route_description' => ['required', 'string', 'max:255'], 'delay_threshold_hours' => ['required', 'integer', 'min:1', 'max:720'],
            'primary_exception' => ['required', Rule::in(['CUSTOMS_HOLD', 'WEATHER_DELAY', 'PORT_CONGESTION', 'DAMAGED', 'MISROUTED', 'DOCUMENTATION_ISSUE'])],
            'target_kpi' => ['required', 'string', 'max:255'], 'description' => ['nullable', 'string', 'max:1000'],
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $scenario->update($data);

        return back()->with('success', 'Konfigurasi skenario berhasil diperbarui.');
    }

    public function destroy(ScenarioConfig $scenario): RedirectResponse
    {
        if ($scenario->shipments()->exists()) {
            return back()->withErrors(['scenario' => 'Skenario ini masih terhubung dengan pengiriman dan tidak dapat dihapus.']);
        }
        $scenario->delete();

        return back()->with('success', 'Skenario berhasil dihapus.');
    }
}
