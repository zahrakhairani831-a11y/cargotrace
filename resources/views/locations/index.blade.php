@extends('layouts.app')

@section('title', 'Ports & Logistics Nodes')
@section('page_title', 'Ports & Logistics Nodes Directory')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-[#0F172A]">Maritime Seaports & Container Terminals</h2>
            <p class="text-xs text-[#475569]">Global geospatial routing coordinates and terminal facilities supporting international voyages.</p>
        </div>
        <button type="button" onclick="document.getElementById('addLocationModal').classList.remove('hidden')"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#0F172A] hover:bg-[#020617] text-white text-xs font-bold shadow-xs transition-all">
            <svg class="w-4 h-4 text-[#0284C7]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <span>Register Location</span>
        </button>
    </div>

    <!-- Locations Table -->
    <div class="ct-card bg-white border border-[#CBD5E1] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-[#CBD5E1] bg-[#F1F5F9] text-[#475569] uppercase tracking-wider text-[10px]">
                        <th class="py-3 px-4 font-bold">UN/LOCODE</th>
                        <th class="py-3 px-4 font-bold">Port Name</th>
                        <th class="py-3 px-4 font-bold">City & Country</th>
                        <th class="py-3 px-4 font-bold">Coordinates (Lat, Lng)</th>
                        <th class="py-3 px-4 font-bold">Timezone</th>
                        <th class="py-3 px-4 font-bold text-center">Outbound</th>
                        <th class="py-3 px-4 font-bold text-center">Inbound</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#CBD5E1]/40">
                    @forelse($locations as $loc)
                        <tr class="hover:bg-[#F1F5F9]/80 transition-colors">
                            <td class="py-3.5 px-4 font-mono font-bold text-[#0F172A]">
                                <span class="px-2 py-1 rounded bg-[#F8FAFC] border border-[#CBD5E1]">
                                    {{ $loc->code }}
                                </span>
                            </td>

                            <td class="py-3.5 px-4 font-bold text-[#0F172A]">
                                {{ $loc->name }}
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="font-medium text-[#0F172A]">{{ $loc->city }}</span>,
                                <span class="text-[#475569]">{{ $loc->country_name }} ({{ $loc->country_code }})</span>
                            </td>

                            <td class="py-3.5 px-4 font-mono text-[11px] text-[#475569]">
                                {{ number_format($loc->latitude, 4) }}, {{ number_format($loc->longitude, 4) }}
                            </td>

                            <td class="py-3.5 px-4 font-mono text-[11px] text-[#475569]">
                                {{ $loc->timezone }}
                            </td>

                            <td class="py-3.5 px-4 text-center font-mono font-bold text-[#0F172A]">
                                {{ $loc->origin_shipments_count }}
                            </td>

                            <td class="py-3.5 px-4 text-center font-mono font-bold text-[#0F172A]">
                                {{ $loc->destination_shipments_count }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-[#475569]">No locations registered.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($locations->hasPages())
            <div class="p-4 border-t border-[#CBD5E1] bg-[#F1F5F9]">
                {{ $locations->links() }}
            </div>
        @endif
    </div>
</div>

<!-- ADD LOCATION MODAL -->
<div id="addLocationModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-xs p-4 hidden">
    <div class="ct-card bg-white max-w-lg w-full p-6 border border-[#CBD5E1] shadow-xl space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-[#CBD5E1]">
            <h3 class="text-sm font-bold text-[#0F172A]">Register Maritime Port / Logistics Node</h3>
            <button type="button" onclick="document.getElementById('addLocationModal').classList.add('hidden')" class="text-[#475569] hover:text-[#0F172A] text-lg font-bold">&times;</button>
        </div>

        <form method="POST" action="{{ route('locations.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">UN/LOCODE *</label>
                    <input type="text" name="code" required placeholder="e.g. IDSUB"
                        class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Port / Facility Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Port of Tanjung Perak"
                        class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                </div>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div class="col-span-1">
                    <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">City *</label>
                    <input type="text" name="city" required placeholder="Surabaya"
                        class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Country Name *</label>
                    <input type="text" name="country_name" required placeholder="Indonesia"
                        class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">2-Letter Code *</label>
                    <input type="text" name="country_code" required maxlength="2" placeholder="ID"
                        class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] uppercase focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Latitude *</label>
                    <input type="number" step="0.000001" name="latitude" required placeholder="-7.1983"
                        class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Longitude *</label>
                    <input type="number" step="0.000001" name="longitude" required placeholder="112.7333"
                        class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Timezone *</label>
                <input type="text" name="timezone" required value="Asia/Jakarta" placeholder="e.g. Asia/Jakarta, Europe/London"
                    class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('addLocationModal').classList.add('hidden')"
                    class="px-4 py-2 rounded-xl border border-[#CBD5E1] text-xs font-bold text-[#475569] hover:bg-[#F8FAFC]">
                    Cancel
                </button>
                <button type="submit"
                    class="px-5 py-2 rounded-xl bg-[#0F172A] hover:bg-[#020617] text-white text-xs font-bold shadow-xs">
                    Save Location
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
