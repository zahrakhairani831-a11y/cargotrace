@extends('layouts.app')

@section('title', 'Audit Trail')
@section('page_title', 'Immutable System Audit Trail')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-[#0F172A]">Governance & Compliance Audit Trail</h2>
            <p class="text-xs text-[#475569]">Cryptographically verifiable and immutable activity records for state changes, exceptions, and user operations.</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center px-3 py-1.5 rounded-xl bg-white border border-[#CBD5E1] text-xs font-mono font-bold text-[#0F172A]">
                Total Records: {{ $logs->total() }}
            </span>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="ct-card bg-white p-5 border border-[#CBD5E1]">
        <form method="GET" action="{{ route('audit-logs.index') }}" class="flex items-center gap-3">
            <div class="flex-1">
                <label class="block text-[11px] font-bold text-[#475569] uppercase tracking-wider mb-1">Filter by Action</label>
                <select name="action" class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                    <option value="">All Actions</option>
                    <option value="SHIPMENT_CREATED" {{ request('action') === 'SHIPMENT_CREATED' ? 'selected' : '' }}>SHIPMENT_CREATED</option>
                    <option value="STATUS_TRANSITION" {{ request('action') === 'STATUS_TRANSITION' ? 'selected' : '' }}>STATUS_TRANSITION</option>
                    <option value="EXCEPTION_REPORTED" {{ request('action') === 'EXCEPTION_REPORTED' ? 'selected' : '' }}>EXCEPTION_REPORTED</option>
                    <option value="EXCEPTION_RESOLVED" {{ request('action') === 'EXCEPTION_RESOLVED' ? 'selected' : '' }}>EXCEPTION_RESOLVED</option>
                </select>
            </div>
            <div class="pt-5 flex items-center gap-2">
                <button type="submit" class="py-2 px-4 rounded-xl bg-[#0F172A] text-white hover:bg-[#020617] text-xs font-semibold shadow-xs">
                    Filter
                </button>
                <a href="{{ route('audit-logs.index') }}" class="py-2 px-3 rounded-xl border border-[#CBD5E1] hover:bg-[#F8FAFC] text-[#475569] text-xs font-medium">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Audit Logs Table -->
    <div class="ct-card bg-white border border-[#CBD5E1] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-[#CBD5E1] bg-[#F1F5F9] text-[#475569] uppercase tracking-wider text-[10px]">
                        <th class="py-3 px-4 font-bold">Timestamp</th>
                        <th class="py-3 px-4 font-bold">Actor</th>
                        <th class="py-3 px-4 font-bold">Action Event</th>
                        <th class="py-3 px-4 font-bold">Entity</th>
                        <th class="py-3 px-4 font-bold">Payload Changes</th>
                        <th class="py-3 px-4 font-bold">Network Origin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#CBD5E1]/40">
                    @forelse($logs as $log)
                        <tr class="hover:bg-[#F1F5F9]/80 transition-colors">
                            <td class="py-3.5 px-4 font-mono text-[11px] text-[#475569] whitespace-nowrap">
                                {{ $log->created_at->format('d M Y H:i:s') }}
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="font-bold text-[#0F172A]">{{ $log->user->name ?? 'System Process' }}</span>
                                <span class="block text-[10px] text-[#475569] uppercase">{{ $log->user->role ?? '-' }}</span>
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-md text-[10px] font-mono font-bold uppercase
                                    @if($log->action === 'STATUS_TRANSITION') bg-blue-100 text-blue-800
                                    @elseif($log->action === 'EXCEPTION_REPORTED') bg-rose-100 text-rose-800
                                    @elseif($log->action === 'EXCEPTION_RESOLVED') bg-emerald-100 text-emerald-800
                                    @else bg-stone-100 text-stone-800 @endif">
                                    {{ $log->action }}
                                </span>
                            </td>

                            <td class="py-3.5 px-4 font-mono text-[11px]">
                                {{ class_basename($log->auditable_type) }} #{{ $log->auditable_id }}
                            </td>

                            <td class="py-3.5 px-4 max-w-md font-mono text-[10px] text-[#0F172A]">
                                <pre class="bg-[#F1F5F9] p-2 rounded border border-[#CBD5E1]/50 overflow-x-auto whitespace-pre-wrap">{{ json_encode(['old' => $log->old_values, 'new' => $log->new_values], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                            </td>

                            <td class="py-3.5 px-4 font-mono text-[11px] text-[#475569] whitespace-nowrap">
                                <div>{{ $log->ip_address ?? '127.0.0.1' }}</div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-[#475569]">
                                No audit records logged.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
            <div class="p-4 border-t border-[#CBD5E1] bg-[#F1F5F9]">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
