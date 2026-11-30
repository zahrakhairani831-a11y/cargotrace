<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CarrierController extends Controller
{
    public function index(): View
    {
        $carriers = Carrier::withCount('shipments')->latest()->paginate(10);
        return view('carriers.index', compact('carriers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:carriers,code',
            'name' => 'required|string|max:255',
            'mode' => 'required|string|in:OCEAN,AIR,LAND,MULTIMODAL',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:50',
            'tracking_url_template' => 'nullable|url|max:255',
        ]);

        $validated['is_active'] = true;
        Carrier::create($validated);

        return redirect()->route('carriers.index')->with('success', "Carrier {$validated['name']} registered successfully.");
    }
}
