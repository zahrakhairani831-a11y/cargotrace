@extends('layouts.app')

@section('title', 'Bonded Warehouses & CFS')
@section('page_title', 'Warehouses & Container Freight Stations (CFS)')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Bonded Logistics Centers & Cross-Dock Hubs</h2>
            <p class="text-xs text-slate-500">Storage capacity, temperature-controlled facilities, and customs bonded yards across key maritime gates.</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-xs text-slate-500 font-mono bg-white px-3 py-1.5 rounded-xl border border-slate-200">
                Total Area: <b class="text-slate-800">{{ number_format($totalCapacity) }} m²</b>
            </span>
            <span class="text-xs text-slate-500 font-mono bg-white px-3 py-1.5 rounded-xl border border-slate-200">
                Avg Utilization: <b class="text-blue-600">{{ $avgUtilization }}%</b>
            </span>
        </div>
    </div>

    <!-- Warehouses Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($warehouses as $wh)
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex flex-col justify-between space-y-4">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="px-2.5 py-1 rounded-md text-xs font-mono font-bold bg-slate-100 text-slate-800 border border-slate-200">
                            {{ $wh['code'] }}
                        </span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">
                            {{ $wh['status'] }}
                        </span>
                    </div>

                    <h3 class="text-sm font-bold text-slate-900 leading-snug">{{ $wh['name'] }}</h3>
                    <p class="text-xs text-slate-500 mt-1">{{ $wh['city'] }}, {{ $wh['country'] }}</p>

                    <div class="mt-4 pt-3 border-t border-slate-100 space-y-2 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-400">Total Floor Space:</span>
                            <span class="font-mono font-semibold text-slate-800">{{ number_format($wh['capacity_sqm']) }} m²</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-400">Cold Chain / Reefer:</span>
                            <span class="font-semibold {{ $wh['temp_controlled'] ? 'text-cyan-600' : 'text-slate-500' }}">
                                {{ $wh['temp_controlled'] ? 'Equipped (-20°C to +8°C)' : 'Ambient Only' }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-400">Security Grade:</span>
                            <span class="text-slate-700 font-medium text-[11px]">{{ $wh['security_level'] }}</span>
                        </div>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100">
                    <div class="flex items-center justify-between text-xs mb-1">
                        <span class="text-slate-400">Current Occupancy</span>
                        <span class="font-mono font-bold {{ $wh['utilization_rate'] > 85 ? 'text-amber-600' : 'text-slate-700' }}">{{ $wh['utilization_rate'] }}%</span>
                    </div>
                    <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                        <div class="h-2 rounded-full {{ $wh['utilization_rate'] > 85 ? 'bg-amber-500' : 'bg-blue-600' }}" style="width: {{ $wh['utilization_rate'] }}%"></div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
