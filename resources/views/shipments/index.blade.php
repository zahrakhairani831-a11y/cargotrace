@extends('layouts.app')

@section('title', 'Shipments Directory')
@section('page_title', 'Shipments Directory')

@section('content')
<div class="space-y-6">
    <!-- Header with Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-[#0F172A]">Consignment & Cargo Listings</h2>
            <p class="text-xs text-[#475569]">Track, filter, and monitor active shipments across all international trade lanes.</p>
        </div>
        @if(auth()->user()->isAdmin() || auth()->user()->isOperator())
            <a href="{{ route('shipments.create') }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#0F172A] hover:bg-[#020617] text-white text-xs font-bold shadow-sm transition-all">
                <svg class="w-4 h-4 text-[#0284C7]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span>New Shipment</span>
            </a>
        @endif
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="ct-card bg-white p-5 border border-[#CBD5E1]">
        <form method="GET" action="{{ route('shipments.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <!-- Search Text -->
            <div>
                <label class="block text-[11px] font-bold text-[#475569] uppercase tracking-wider mb-1">Search Reference / Cargo</label>
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="e.g. CT-202611, Electronics..."
                        class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] placeholder-[#475569]/50 focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                </div>
            </div>

            <!-- Status Filter -->
            <div>
                <label class="block text-[11px] font-bold text-[#475569] uppercase tracking-wider mb-1">Lifecycle Status</label>
                <select name="status" class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                    <option value="">All Statuses</option>
                    @foreach(\App\Models\Shipment::VALID_STATUSES as $st)
                        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Corridor Filter -->
            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Trade Lane / Corridor</label>
                <select name="scenario_id" class="w-full px-3 py-2 rounded-xl text-xs bg-slate-50 border border-slate-200 text-slate-800 focus:outline-none focus:ring-1 focus:ring-blue-500">
                    <option value="">All Trade Lanes</option>
                    @foreach($scenarios as $sc)
                        <option value="{{ $sc->id }}" {{ request('scenario_id') == $sc->id ? 'selected' : '' }}>
                            {{ $sc->name }} ({{ $sc->route_code }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Delayed Status -->
            <div>
                <label class="block text-[11px] font-bold text-[#475569] uppercase tracking-wider mb-1">Delay Condition</label>
                <select name="delayed" class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                    <option value="">All Shipments</option>
                    <option value="1" {{ request('delayed') === '1' ? 'selected' : '' }}>Delayed Only</option>
                    <option value="0" {{ request('delayed') === '0' ? 'selected' : '' }}>On Schedule Only</option>
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-[#475569] uppercase tracking-wider mb-1">Carrier</label>
                <select name="carrier_id" class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A]">
                    <option value="">All Carriers</option>
                    @foreach($carriers as $carrier)<option value="{{ $carrier->id }}" @selected(request('carrier_id') == $carrier->id)>{{ $carrier->name }}</option>@endforeach
                </select>
            </div>

            @foreach(['origin_id' => 'Origin', 'destination_id' => 'Destination'] as $field => $label)
                <div>
                    <label class="block text-[11px] font-bold text-[#475569] uppercase tracking-wider mb-1">{{ $label }}</label>
                    <select name="{{ $field }}" class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A]">
                        <option value="">All Locations</option>
                        @foreach($locations as $location)<option value="{{ $location->id }}" @selected(request($field) == $location->id)>{{ $location->city }}, {{ $location->country_code }}</option>@endforeach
                    </select>
                </div>
            @endforeach

            <div>
                <label class="block text-[11px] font-bold text-[#475569] uppercase tracking-wider mb-1">Tanggal Mulai</label>
                <input type="date" name="from" value="{{ request('from') }}" class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A]">
            </div>

            <div>
                <label class="block text-[11px] font-bold text-[#475569] uppercase tracking-wider mb-1">Tanggal Akhir</label>
                <input type="date" name="to" value="{{ request('to') }}" class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A]">
            </div>

            <div>
                <label class="block text-[11px] font-bold text-[#475569] uppercase tracking-wider mb-1">Urutkan</label>
                <select name="sort" class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A]">
                    @foreach(['created_at' => 'Terbaru', 'shipment_number' => 'Nomor Resi', 'status' => 'Status', 'current_eta' => 'ETA', 'expected_arrival' => 'Perkiraan Tiba'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('sort', 'created_at') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-[#475569] uppercase tracking-wider mb-1">Arah Urutan</label>
                <select name="direction" class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A]">
                    <option value="desc" @selected(request('direction', 'desc') === 'desc')>Menurun</option>
                    <option value="asc" @selected(request('direction') === 'asc')>Menaik</option>
                </select>
            </div>

            <!-- Actions -->
            <div class="flex items-end gap-2">
                <button type="submit"
                    class="flex-1 py-2 px-3 rounded-xl bg-[#0F172A] text-white hover:bg-[#020617] text-xs font-semibold shadow-xs transition-all flex items-center justify-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                    </svg>
                    <span>Filter</span>
                </button>
                <a href="{{ route('shipments.index') }}"
                    class="py-2 px-3 rounded-xl border border-[#CBD5E1] hover:bg-[#F8FAFC] text-[#475569] text-xs font-medium transition-all">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Shipments Table -->
    <div class="ct-card bg-white border border-[#CBD5E1] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-[#CBD5E1] bg-[#F1F5F9] text-[#475569] uppercase tracking-wider text-[10px]">
                        <th class="py-3 px-4 font-bold">Consignment No.</th>
                        <th class="py-3 px-4 font-bold">Trade Corridor</th>
                        <th class="py-3 px-4 font-bold">Origin &rarr; Destination</th>
                        <th class="py-3 px-4 font-bold">Carrier & Cargo</th>
                        <th class="py-3 px-4 font-bold">Current ETA</th>
                        <th class="py-3 px-4 font-bold">Status</th>
                        <th class="py-3 px-4 font-bold">Delay SLA</th>
                        <th class="py-3 px-4 font-bold text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#CBD5E1]/40">
                    @forelse($shipments as $shipment)
                        <tr class="hover:bg-[#F1F5F9]/80 transition-colors">
                            <td class="py-3.5 px-4">
                                <a href="{{ route('shipments.show', $shipment) }}" class="font-mono font-bold text-[#0F172A] hover:text-[#0284C7] hover:underline flex items-center gap-1.5">
                                    <span>{{ $shipment->shipment_number }}</span>
                                </a>
                                <span class="text-[10px] text-[#475569] block">{{ $shipment->customer->company_name ?? $shipment->customer->name }}</span>
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                    @if($shipment->scenario->scenario_key === 'SCENARIO_A') bg-amber-100 text-amber-900 border border-amber-300
                                    @elseif($shipment->scenario->scenario_key === 'SCENARIO_B') bg-sky-100 text-sky-900 border border-sky-300
                                    @else bg-emerald-100 text-emerald-900 border border-emerald-300 @endif">
                                    {{ $shipment->scenario->route_code }}
                                </span>
                                <span class="block text-[10px] text-[#475569] mt-0.5 font-mono">Max: {{ $shipment->scenario->delay_threshold_hours }}h</span>
                            </td>

                            <td class="py-3.5 px-4">
                                <div class="font-semibold text-[#0F172A] flex items-center gap-1">
                                    <span>{{ $shipment->origin->city }}</span>
                                    <span class="text-[#0284C7]">&rarr;</span>
                                    <span>{{ $shipment->destination->city }}</span>
                                </div>
                                <span class="text-[10px] text-[#475569] block">{{ $shipment->origin->code }} to {{ $shipment->destination->code }}</span>
                            </td>

                            <td class="py-3.5 px-4">
                                <div class="font-medium text-[#0F172A]">{{ $shipment->carrier->name }}</div>
                                <div class="text-[11px] text-[#475569] truncate max-w-xs">{{ $shipment->cargo_type }} &bull; {{ number_format($shipment->total_weight_kg) }} kg</div>
                            </td>

                            <td class="py-3.5 px-4 font-mono">
                                <div>{{ $shipment->current_eta ? $shipment->current_eta->format('d M Y H:i') : '-' }}</div>
                                @if($shipment->is_delayed)
                                    <span class="text-[10px] font-bold text-amber-700 block">+{{ $shipment->delay_hours }}h Delay</span>
                                @else
                                    <span class="text-[10px] text-emerald-700 block font-sans">On Time</span>
                                @endif
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase
                                    @if($shipment->status === 'DELIVERED') bg-emerald-100 text-emerald-800 border border-emerald-300
                                    @elseif($shipment->status === 'IN_TRANSIT') bg-blue-100 text-blue-800 border border-blue-300
                                    @elseif($shipment->status === 'PICKED_UP') bg-indigo-100 text-indigo-800 border border-indigo-300
                                    @elseif($shipment->status === 'BOOKED') bg-amber-100 text-amber-800 border border-amber-300
                                    @else bg-stone-100 text-stone-800 border border-stone-300 @endif">
                                    {{ $shipment->status }}
                                </span>
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                    @if($shipment->delay_severity === 'HIGH') bg-rose-100 text-rose-800 border border-rose-300
                                    @elseif($shipment->delay_severity === 'MEDIUM') bg-amber-100 text-amber-800 border border-amber-300
                                    @elseif($shipment->delay_severity === 'LOW') bg-yellow-100 text-yellow-800 border border-yellow-300
                                    @else bg-emerald-50 text-emerald-700 @endif">
                                    {{ $shipment->delay_severity }}
                                </span>
                            </td>

                            <td class="py-3.5 px-4 text-right">
                                <a href="{{ route('shipments.show', $shipment) }}"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-[#CBD5E1] hover:bg-[#0F172A] hover:text-white hover:border-[#0F172A] text-[#0F172A] font-semibold transition-all">
                                    <span>Details</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-[#475569]">
                                <svg class="w-12 h-12 mx-auto text-[#CBD5E1] mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                                <p class="text-sm font-bold text-[#0F172A]">No shipments found</p>
                                <p class="text-xs text-[#475569] mt-1">Try refining your filter criteria or register a new shipment.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($shipments->hasPages())
            <div class="p-4 border-t border-[#CBD5E1] bg-[#F1F5F9]">
                {{ $shipments->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
