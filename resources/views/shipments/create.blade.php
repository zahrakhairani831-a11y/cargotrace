@extends('layouts.app')

@section('title', 'Register New Shipment')
@section('page_title', 'Register New Shipment')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-bold text-[#0F172A]">Create Consignment & Shipping Order</h2>
            <p class="text-xs text-[#475569]">Initialize a new international shipment under one of the 3 mandatory trade corridors.</p>
        </div>
        <a href="{{ route('shipments.index') }}"
            class="px-3 py-1.5 rounded-xl border border-[#CBD5E1] hover:bg-white text-xs font-semibold text-[#475569] transition-all">
            &larr; Back to Shipments
        </a>
    </div>

    @if ($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs">
            <p class="font-bold mb-1">Please correct the following errors:</p>
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('shipments.store') }}" class="space-y-6">
        @csrf

        <!-- 1. Stakeholders & Scenario Corridor -->
        <div class="ct-card bg-white p-6 border border-[#CBD5E1] space-y-4">
            <h3 class="text-sm font-bold text-[#0F172A] uppercase tracking-wide border-b border-[#CBD5E1]/60 pb-2">
                1. Stakeholders & Trade Corridor
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <!-- Customer Shipper -->
                <div>
                    <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Customer / Shipper *</label>
                    <select name="customer_id" required class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                        <option value="">Select Customer</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}" {{ old('customer_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->company_name ?? $c->name }} ({{ $c->email }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Carrier -->
                <div>
                    <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Carrier Line *</label>
                    <select name="carrier_id" required class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                        <option value="">Select Carrier</option>
                        @foreach($carriers as $car)
                            <option value="{{ $car->id }}" {{ old('carrier_id') == $car->id ? 'selected' : '' }}>
                                {{ $car->name }} ({{ $car->mode }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Trade Lane -->
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1">Trade Corridor / Route *</label>
                    <select name="scenario_id" required class="w-full px-3 py-2 rounded-xl text-xs bg-slate-50 border border-slate-200 text-slate-800 focus:outline-none focus:ring-1 focus:ring-blue-500">
                        <option value="">Select Trade Lane</option>
                        @foreach($scenarios as $sc)
                            <option value="{{ $sc->id }}" {{ old('scenario_id') == $sc->id ? 'selected' : '' }}>
                                {{ $sc->name }} ({{ $sc->route_code }} - Max SLA {{ $sc->delay_threshold_hours }}h)
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- 2. Routing Ports -->
        <div class="ct-card bg-white p-6 border border-[#CBD5E1] space-y-4">
            <h3 class="text-sm font-bold text-[#0F172A] uppercase tracking-wide border-b border-[#CBD5E1]/60 pb-2">
                2. Origin & Destination Logistics Nodes
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Origin -->
                <div>
                    <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Origin Port / Hub *</label>
                    <select name="origin_id" required class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                        <option value="">Select Origin Location</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ old('origin_id') == $loc->id ? 'selected' : '' }}>
                                {{ $loc->name }} ({{ $loc->code }} - {{ $loc->city }}, {{ $loc->country_name }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Destination -->
                <div>
                    <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Destination Port / Hub *</label>
                    <select name="destination_id" required class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                        <option value="">Select Destination Location</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ old('destination_id') == $loc->id ? 'selected' : '' }}>
                                {{ $loc->name }} ({{ $loc->code }} - {{ $loc->city }}, {{ $loc->country_name }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- 3. Schedule & Timelines -->
        <div class="ct-card bg-white p-6 border border-[#CBD5E1] space-y-4">
            <h3 class="text-sm font-bold text-[#0F172A] uppercase tracking-wide border-b border-[#CBD5E1]/60 pb-2">
                3. Timelines & Estimated Arrival
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Expected Departure *</label>
                    <input type="datetime-local" name="expected_departure" required value="{{ old('expected_departure', now()->format('Y-m-d\TH:i')) }}"
                        class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Expected Arrival *</label>
                    <input type="datetime-local" name="expected_arrival" required value="{{ old('expected_arrival', now()->addDays(14)->format('Y-m-d\TH:i')) }}"
                        class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Initial ETA (optional)</label>
                    <input type="datetime-local" name="current_eta" value="{{ old('current_eta') }}"
                        class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                </div>
            </div>
        </div>

        <!-- 4. Cargo Specifications -->
        <div class="ct-card bg-white p-6 border border-[#CBD5E1] space-y-4">
            <h3 class="text-sm font-bold text-[#0F172A] uppercase tracking-wide border-b border-[#CBD5E1]/60 pb-2">
                4. Cargo Specifications & Dimensions
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-1">
                    <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Cargo Description *</label>
                    <input type="text" name="cargo_type" required value="{{ old('cargo_type') }}" placeholder="e.g. Industrial Automation Equipment"
                        class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Total Weight (kg) *</label>
                    <input type="number" step="0.1" name="total_weight_kg" required value="{{ old('total_weight_kg', 1250) }}"
                        class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Total Volume (CBM) *</label>
                    <input type="number" step="0.01" name="total_volume_cbm" required value="{{ old('total_volume_cbm', 15.5) }}"
                        class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Operational Notes (Optional)</label>
                <textarea name="notes" rows="2" placeholder="e.g. Temperature-controlled container requested. Priority handling."
                    class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">{{ old('notes') }}</textarea>
            </div>
        </div>

        <!-- 5. Initial Manifest Item -->
        <div class="ct-card bg-white p-6 border border-[#CBD5E1] space-y-4">
            <h3 class="text-sm font-bold text-[#0F172A] uppercase tracking-wide border-b border-[#CBD5E1]/60 pb-2">
                5. Manifest Packing List (Primary Item)
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                <div class="sm:col-span-2">
                    <label class="block text-[11px] font-bold text-[#475569] uppercase tracking-wider mb-1">Item Description</label>
                    <input type="text" name="items[0][item_description]" value="{{ old('items.0.item_description', 'High-Precision Modular Sensors') }}"
                        class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-[#475569] uppercase tracking-wider mb-1">Quantity</label>
                    <input type="number" name="items[0][quantity]" value="{{ old('items.0.quantity', 50) }}" min="1"
                        class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-[#475569] uppercase tracking-wider mb-1">HS Tariff Code</label>
                    <input type="text" name="items[0][hs_code]" value="{{ old('items.0.hs_code', '9026.20.00') }}" placeholder="e.g. 9026.20"
                        class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('shipments.index') }}"
                class="px-5 py-2.5 rounded-xl border border-[#CBD5E1] text-xs font-bold text-[#475569] hover:bg-white transition-all">
                Cancel
            </a>
            <button type="submit"
                class="px-6 py-2.5 rounded-xl bg-[#0F172A] hover:bg-[#020617] text-white text-xs font-bold shadow-sm transition-all flex items-center gap-2">
                <svg class="w-4 h-4 text-[#0284C7]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                <span>Register Shipment</span>
            </button>
        </div>
    </form>
</div>
@endsection
