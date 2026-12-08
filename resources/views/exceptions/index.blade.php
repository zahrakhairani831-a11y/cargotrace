@extends('layouts.app')

@section('title', 'Shipment Exceptions')
@section('page_title', 'Exceptions & Disruption Management')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-[#0F172A]">Operational Exceptions & Incident Registry</h2>
            <p class="text-xs text-[#475569]">Track customs holds, weather delays, port congestion, and cargo compliance resolutions.</p>
        </div>
        @if(auth()->user()->isAdmin() || auth()->user()->isOperator())
            <button type="button" onclick="document.getElementById('reportGlobalModal').classList.remove('hidden')"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-rose-700 hover:bg-rose-800 text-white text-xs font-bold shadow-xs transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
                <span>Report New Exception</span>
            </button>
        @endif
    </div>

    <!-- Filter Bar -->
    <div class="ct-card bg-white p-5 border border-[#CBD5E1]">
        <form method="GET" action="{{ route('exceptions.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
                <label class="block text-[11px] font-bold text-[#475569] uppercase tracking-wider mb-1">Exception Type</label>
                <select name="type" class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                    <option value="">All Types</option>
                    @foreach([\App\Models\ShipmentException::TYPE_CUSTOMS_HOLD, \App\Models\ShipmentException::TYPE_WEATHER_DELAY, \App\Models\ShipmentException::TYPE_PORT_CONGESTION, \App\Models\ShipmentException::TYPE_DAMAGED, \App\Models\ShipmentException::TYPE_MISROUTED, \App\Models\ShipmentException::TYPE_DOCUMENTATION_ISSUE] as $t)
                        <option value="{{ $t }}" {{ request('type') === $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-[#475569] uppercase tracking-wider mb-1">Severity</label>
                <select name="severity" class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                    <option value="">All Severities</option>
                    <option value="LOW" {{ request('severity') === 'LOW' ? 'selected' : '' }}>LOW</option>
                    <option value="MEDIUM" {{ request('severity') === 'MEDIUM' ? 'selected' : '' }}>MEDIUM</option>
                    <option value="HIGH" {{ request('severity') === 'HIGH' ? 'selected' : '' }}>HIGH</option>
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-[#475569] uppercase tracking-wider mb-1">Status</label>
                <select name="status" class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                    <option value="">All Statuses</option>
                    <option value="OPEN" {{ request('status') === 'OPEN' ? 'selected' : '' }}>OPEN</option>
                    <option value="INVESTIGATING" {{ request('status') === 'INVESTIGATING' ? 'selected' : '' }}>INVESTIGATING</option>
                    <option value="RESOLVED" {{ request('status') === 'RESOLVED' ? 'selected' : '' }}>RESOLVED</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                    class="flex-1 py-2 px-3 rounded-xl bg-[#0F172A] text-white hover:bg-[#020617] text-xs font-semibold shadow-xs transition-all">
                    Filter
                </button>
                <a href="{{ route('exceptions.index') }}"
                    class="py-2 px-3 rounded-xl border border-[#CBD5E1] hover:bg-[#F8FAFC] text-[#475569] text-xs font-medium transition-all">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Exceptions List Table -->
    <div class="ct-card bg-white border border-[#CBD5E1] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-[#CBD5E1] bg-[#F1F5F9] text-[#475569] uppercase tracking-wider text-[10px]">
                        <th class="py-3 px-4 font-bold">Shipment No.</th>
                        <th class="py-3 px-4 font-bold">Exception Type</th>
                        <th class="py-3 px-4 font-bold">Severity</th>
                        <th class="py-3 px-4 font-bold">Root Cause</th>
                        <th class="py-3 px-4 font-bold">Status</th>
                        <th class="py-3 px-4 font-bold">Reported Time</th>
                        <th class="py-3 px-4 font-bold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#CBD5E1]/40">
                    @forelse($exceptions as $exc)
                        <tr class="hover:bg-[#F1F5F9]/80 transition-colors">
                            <td class="py-3.5 px-4 font-mono font-bold text-[#0F172A]">
                                <a href="{{ route('shipments.show', $exc->shipment) }}" class="hover:text-[#0284C7] hover:underline">
                                    {{ $exc->shipment->shipment_number }}
                                </a>
                                <span class="block text-[10px] text-[#475569] font-sans font-normal">{{ $exc->shipment->carrier->name }}</span>
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="font-bold text-[#0F172A]">{{ $exc->exception_type }}</span>
                                <span class="block text-[10px] text-[#475569]">{{ $exc->shipment->scenario->name }}</span>
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                    @if($exc->severity === 'HIGH') bg-rose-100 text-rose-800 border border-rose-300
                                    @elseif($exc->severity === 'MEDIUM') bg-amber-100 text-amber-800 border border-amber-300
                                    @else bg-yellow-100 text-yellow-800 border border-yellow-300 @endif">
                                    {{ $exc->severity }}
                                </span>
                            </td>

                            <td class="py-3.5 px-4 max-w-sm">
                                <p class="text-xs text-[#0F172A]">{{ $exc->root_cause }}</p>
                                @if($exc->resolution_notes)
                                    <div class="mt-1 text-[11px] text-emerald-800 bg-emerald-50 px-2 py-1 rounded border border-emerald-200">
                                        <b>Resolved:</b> {{ $exc->resolution_notes }}
                                    </div>
                                @endif
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase
                                    @if($exc->status === 'RESOLVED') bg-emerald-100 text-emerald-800 border border-emerald-300
                                    @else bg-rose-100 text-rose-800 border border-rose-300 @endif">
                                    {{ $exc->status }}
                                </span>
                            </td>

                            <td class="py-3.5 px-4 font-mono text-[11px] text-[#475569]">
                                {{ $exc->reported_at->format('d M Y H:i') }}
                                <span class="block text-[10px]">by {{ $exc->createdBy->name ?? 'System' }}</span>
                            </td>

                            <td class="py-3.5 px-4 text-right">
                                <a href="{{ route('shipments.show', $exc->shipment) }}"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-[#CBD5E1] hover:bg-[#0F172A] hover:text-white text-[#0F172A] font-semibold transition-all">
                                    <span>Inspect</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-[#475569]">
                                <p class="text-sm font-bold text-[#0F172A]">No exceptions found</p>
                                <p class="text-xs text-[#475569] mt-1">All monitored trade lanes and shipments are operating without unresolved disruptions.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($exceptions->hasPages())
            <div class="p-4 border-t border-[#CBD5E1] bg-[#F1F5F9]">
                {{ $exceptions->links() }}
            </div>
        @endif
    </div>
</div>

<!-- GLOBAL REPORT EXCEPTION MODAL -->
@if(auth()->user()->isAdmin() || auth()->user()->isOperator())
    <div id="reportGlobalModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-xs p-4 hidden">
        <div class="ct-card bg-white max-w-lg w-full p-6 border border-[#CBD5E1] shadow-xl space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-[#CBD5E1]">
                <h3 class="text-sm font-bold text-rose-900">Log Operational Shipment Exception</h3>
                <button type="button" onclick="document.getElementById('reportGlobalModal').classList.add('hidden')" class="text-[#475569] hover:text-[#0F172A] text-lg font-bold">&times;</button>
            </div>

            <form method="POST" action="{{ route('exceptions.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Target Shipment *</label>
                    <select name="shipment_id" required class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-rose-500">
                        <option value="">Select Shipment</option>
                        @foreach($shipments as $s)
                            <option value="{{ $s->id }}">
                                {{ $s->shipment_number }} &bull; {{ $s->origin->city }} &rarr; {{ $s->destination->city }} ({{ $s->carrier->name }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Exception Type *</label>
                        <select name="exception_type" required class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-rose-500">
                            <option value="CUSTOMS_HOLD">CUSTOMS_HOLD</option>
                            <option value="WEATHER_DELAY">WEATHER_DELAY</option>
                            <option value="PORT_CONGESTION">PORT_CONGESTION</option>
                            <option value="DAMAGED">DAMAGED</option>
                            <option value="MISROUTED">MISROUTED</option>
                            <option value="DOCUMENTATION_ISSUE">DOCUMENTATION_ISSUE</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Severity *</label>
                        <select name="severity" required class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-rose-500">
                            <option value="LOW">LOW</option>
                            <option value="MEDIUM" selected>MEDIUM</option>
                            <option value="HIGH">HIGH</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Added Delay (hours)</label>
                        <input type="number" name="delay_hours" value="12" min="0"
                            class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-rose-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Checkpoint / Location</label>
                        <input type="text" name="location_name" placeholder="e.g. Singapore Transshipment Port"
                            class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-rose-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Root Cause & Investigation Details *</label>
                    <textarea name="root_cause" rows="3" required placeholder="Detail the root cause and initial mitigation steps..."
                        class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-rose-500"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('reportGlobalModal').classList.add('hidden')"
                        class="px-4 py-2 rounded-xl border border-[#CBD5E1] text-xs font-bold text-[#475569] hover:bg-[#F8FAFC]">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-5 py-2 rounded-xl bg-rose-700 hover:bg-rose-800 text-white text-xs font-bold shadow-xs">
                        Report Exception
                    </button>
                </div>
            </form>
        </div>
    </div>
@endif
@endsection
