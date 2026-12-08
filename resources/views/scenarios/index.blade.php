@extends('layouts.app')

@section('title', 'Shipping Corridors & Trade Lanes')
@section('page_title', 'Shipping Corridors & Trade Lanes')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="text-lg font-bold text-slate-900">Maritime Shipping Corridors & Trade Route Policies</h2>
        <p class="text-xs text-slate-500">
            Real-time tracking and SLA policies across primary international trade corridors, threshold limits, and risk parameters.
        </p>
    </div>

    <details class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
        <summary class="cursor-pointer text-sm font-bold text-slate-900">Tambah skenario rute</summary>
        <form method="POST" action="{{ route('scenarios.store') }}" class="grid grid-cols-1 md:grid-cols-3 gap-3 mt-4">
            @csrf
            <input name="scenario_key" required placeholder="Kunci (mis. SCENARIO_D)" class="rounded-lg border-slate-300 text-sm">
            <input name="name" required placeholder="Nama skenario" class="rounded-lg border-slate-300 text-sm">
            <input name="route_code" required placeholder="Kode rute" class="rounded-lg border-slate-300 text-sm">
            <input name="route_description" required placeholder="Deskripsi rute" class="rounded-lg border-slate-300 text-sm">
            <input type="number" name="delay_threshold_hours" min="1" max="720" required placeholder="Ambang keterlambatan (jam)" class="rounded-lg border-slate-300 text-sm">
            <select name="primary_exception" required class="rounded-lg border-slate-300 text-sm">
                @foreach(['CUSTOMS_HOLD', 'WEATHER_DELAY', 'PORT_CONGESTION', 'DAMAGED', 'MISROUTED', 'DOCUMENTATION_ISSUE'] as $exceptionType)<option value="{{ $exceptionType }}">{{ $exceptionType }}</option>@endforeach
            </select>
            <input name="target_kpi" required placeholder="KPI utama" class="rounded-lg border-slate-300 text-sm">
            <input name="description" placeholder="Catatan tambahan" class="rounded-lg border-slate-300 text-sm">
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" checked> Aktif</label>
            <button class="md:col-span-3 justify-self-start px-4 py-2 rounded-lg bg-slate-900 text-white text-sm font-semibold">Simpan skenario</button>
        </form>
    </details>

    <!-- Corridors Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($scenarios as $sc)
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs flex flex-col justify-between space-y-6">
                <div>
                    <!-- Header -->
                    <div class="flex items-center justify-between mb-3">
                        <span class="px-3 py-1 rounded-lg text-xs font-mono font-bold uppercase tracking-wider bg-slate-900 text-white">
                            {{ $sc->route_code }}
                        </span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $sc->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                            {{ $sc->is_active ? 'Active Corridor' : 'Inactive Corridor' }}
                        </span>
                    </div>

                    <h3 class="text-base font-bold text-slate-900 leading-snug mb-2">{{ $sc->name }}</h3>
                    <p class="text-xs text-slate-500 leading-relaxed mb-4">{{ $sc->description }}</p>

                    <!-- Metrics Grid -->
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2.5 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">SLA Delay Threshold:</span>
                            <span class="font-bold font-mono text-slate-900">{{ $sc->delay_threshold_hours }} hours</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Primary Exception Risk:</span>
                            <span class="font-semibold text-rose-700">{{ $sc->primary_exception }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Key Target Metric (KPI):</span>
                            <span class="font-bold text-blue-600">{{ $sc->target_kpi }}</span>
                        </div>
                    </div>

                    <details class="mt-4">
                        <summary class="cursor-pointer text-xs font-semibold text-blue-700">Ubah konfigurasi</summary>
                        <form method="POST" action="{{ route('scenarios.update', $sc) }}" class="grid grid-cols-1 gap-2 mt-3">
                            @csrf @method('PATCH')
                            <input name="name" value="{{ $sc->name }}" required class="rounded-lg border-slate-300 text-xs">
                            <input name="route_code" value="{{ $sc->route_code }}" required class="rounded-lg border-slate-300 text-xs">
                            <input name="route_description" value="{{ $sc->route_description }}" required class="rounded-lg border-slate-300 text-xs">
                            <input type="number" name="delay_threshold_hours" min="1" max="720" value="{{ $sc->delay_threshold_hours }}" required class="rounded-lg border-slate-300 text-xs">
                            <select name="primary_exception" class="rounded-lg border-slate-300 text-xs">
                                @foreach(['CUSTOMS_HOLD', 'WEATHER_DELAY', 'PORT_CONGESTION', 'DAMAGED', 'MISROUTED', 'DOCUMENTATION_ISSUE'] as $exceptionType)<option value="{{ $exceptionType }}" @selected($sc->primary_exception === $exceptionType)>{{ $exceptionType }}</option>@endforeach
                            </select>
                            <input name="target_kpi" value="{{ $sc->target_kpi }}" required class="rounded-lg border-slate-300 text-xs">
                            <textarea name="description" class="rounded-lg border-slate-300 text-xs">{{ $sc->description }}</textarea>
                            <label class="flex items-center gap-2 text-xs"><input type="checkbox" name="is_active" value="1" @checked($sc->is_active)> Aktif</label>
                            <button class="px-3 py-2 rounded-lg bg-blue-700 text-white text-xs font-semibold">Simpan perubahan</button>
                        </form>
                        <form method="POST" action="{{ route('scenarios.destroy', $sc) }}" class="mt-2" onsubmit="return confirm('Hapus skenario ini?')">
                            @csrf @method('DELETE')
                            <button class="text-xs font-semibold text-rose-700">Hapus skenario</button>
                        </form>
                    </details>
                </div>

                <!-- Statistics Bar -->
                <div class="pt-4 border-t border-slate-100 space-y-2 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Total Consignments:</span>
                        <span class="font-bold font-mono text-sm text-slate-900">{{ $sc->shipments_count }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Delayed Consignments:</span>
                        <span class="font-bold font-mono text-sm {{ $sc->delayed_count > 0 ? 'text-amber-600' : 'text-emerald-600' }}">
                            {{ $sc->delayed_count }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Delivered Successfully:</span>
                        <span class="font-bold font-mono text-sm text-emerald-700">{{ $sc->delivered_count }}</span>
                    </div>

                    @php
                        $adherence = $sc->shipments_count > 0 ? round((($sc->shipments_count - $sc->delayed_count) / $sc->shipments_count) * 100, 1) : 100;
                    @endphp
                    <div class="pt-2">
                        <div class="flex items-center justify-between text-[11px] mb-1">
                            <span class="text-slate-500">SLA Adherence Rate</span>
                            <span class="font-bold font-mono text-slate-800">{{ $adherence }}%</span>
                        </div>
                        <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $adherence }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Comparative Table -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
        <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wide mb-4">
            Corridor Service Level Agreement (SLA) Matrix
        </h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-slate-500 uppercase tracking-wider text-[10px]">
                        <th class="py-3 px-4 font-bold">Route Code</th>
                        <th class="py-3 px-4 font-bold">Corridor Name</th>
                        <th class="py-3 px-4 font-bold">Max SLA</th>
                        <th class="py-3 px-4 font-bold">Vulnerability Focus</th>
                        <th class="py-3 px-4 font-bold">Governance KPI</th>
                        <th class="py-3 px-4 font-bold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($scenarios as $sc)
                        <tr class="hover:bg-slate-50/80">
                            <td class="py-3 px-4 font-mono font-bold text-slate-900">{{ $sc->route_code }}</td>
                            <td class="py-3 px-4 font-medium text-slate-800">{{ $sc->name }}</td>
                            <td class="py-3 px-4 font-mono font-bold">{{ $sc->delay_threshold_hours }} jam</td>
                            <td class="py-3 px-4 text-rose-700 font-semibold">{{ $sc->primary_exception }}</td>
                            <td class="py-3 px-4 font-medium text-blue-600">{{ $sc->target_kpi }}</td>
                            <td class="py-3 px-4"><span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $sc->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">{{ $sc->is_active ? 'ACTIVE' : 'INACTIVE' }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
