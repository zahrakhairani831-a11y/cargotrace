@extends('layouts.app')

@section('title', 'Dasbor Operasional')
@section('page_title', 'Pusat Kendali CargoTrace')

@section('content')
<div class="space-y-6">
    <section class="flex flex-col gap-5 rounded-3xl bg-gradient-to-br from-espresso to-espresso-light p-6 text-white shadow-lg shadow-espresso/10 sm:flex-row sm:items-end sm:justify-between sm:p-8">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-camel-light">Ruang kerja CargoTrace</p>
            <h2 class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">Halo, {{ auth()->user()->name }} 👋</h2>
            <p class="mt-2 max-w-xl text-sm text-white/75">Ini ringkasan aktivitas logistik hari ini. Pilih pengiriman untuk melihat detail atau pantau pergerakannya di peta.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('shipments.index') }}" class="rounded-xl bg-camel px-4 py-2.5 text-sm font-bold text-espresso-deep transition hover:bg-camel-light">Lihat pengiriman</a>
            <a href="{{ route('global-map') }}" class="rounded-xl border border-white/25 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/10">Buka peta</a>
        </div>
    </section>

    <!-- Top KPI Stat Cards -->
    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-6 xl:gap-4">
        <!-- Total Shipments -->
        <div class="bg-white p-5 rounded-2xl border border-khaki shadow-xs">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-bold text-camel-dark uppercase tracking-wider">Total Pengiriman</span>
                <span class="p-1.5 rounded-lg bg-linen-dark text-cocoa">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-espresso">{{ $totalShipments }}</div>
            <p class="text-[11px] text-cocoa mt-1">Semua kiriman yang tercatat</p>
        </div>

        <!-- In Transit -->
        <div class="bg-white p-5 rounded-2xl border border-khaki shadow-xs">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-bold text-camel-dark uppercase tracking-wider">Dalam Perjalanan</span>
                <span class="p-1.5 rounded-lg bg-khaki-light text-cocoa">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-cocoa">{{ $inTransitCount }}</div>
            <p class="text-[11px] text-cocoa mt-1">Sedang bergerak menuju tujuan</p>
        </div>

        <!-- Delivered -->
        <div class="bg-white p-5 rounded-2xl border border-khaki shadow-xs">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-bold text-camel-dark uppercase tracking-wider">Terkirim</span>
                <span class="p-1.5 rounded-lg bg-emerald-50 text-emerald-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-emerald-600">{{ $deliveredCount }}</div>
            <p class="text-[11px] text-emerald-600 mt-1">Berhasil sampai ke penerima</p>
        </div>

        <!-- Delayed -->
        <div class="bg-white p-5 rounded-2xl border border-khaki shadow-xs">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-bold text-camel-dark uppercase tracking-wider">Terlambat</span>
                <span class="p-1.5 rounded-lg bg-amber-50 text-amber-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-amber-600">{{ $delayedCount }}</div>
            <p class="text-[11px] text-amber-600 mt-1">Perlu dicek jadwal dan rutenya</p>
        </div>

        <!-- Open Exceptions -->
        <div class="bg-white p-5 rounded-2xl border border-khaki shadow-xs col-span-2 sm:col-span-1">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-bold text-camel-dark uppercase tracking-wider">Kendala Aktif</span>
                <span class="p-1.5 rounded-lg bg-rose-50 text-rose-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-rose-600">{{ $openExceptionsCount }}</div>
            <p class="text-[11px] text-rose-600 mt-1">Menunggu pemeriksaan tim</p>
        </div>

        <!-- On-time Rate -->
        <div class="bg-white p-5 rounded-2xl border border-khaki shadow-xs col-span-2 sm:col-span-1">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-bold text-camel-dark uppercase tracking-wider">Ketepatan Waktu</span>
                <span class="p-1.5 rounded-lg bg-linen-dark text-cocoa">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l2.5 2.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-espresso">{{ number_format($onTimeRate, 1) }}%</div>
            <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-linen-dark">
                <div class="h-full rounded-full bg-cocoa transition-all" style="width: {{ $onTimeRate }}%"></div>
            </div>
        </div>
    </div>

    <!-- Shipment Analytics -->
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-3">
        <!-- Status Distribution Chart -->
        <div class="bg-white p-5 sm:p-6 rounded-2xl border border-khaki shadow-sm">
            <h2 class="text-sm font-bold text-espresso uppercase tracking-wide mb-1">Perjalanan Kiriman</h2>
            <p class="text-xs text-cocoa mb-4">Lihat posisi setiap kiriman dalam alur pengiriman.</p>
            <div class="relative h-52 flex items-center justify-center">
                <canvas id="statusChart"></canvas>
            </div>
            <div class="mt-4 pt-3 border-t border-khaki-light grid grid-cols-2 gap-2 text-xs">
                @foreach($statusDistribution as $st => $val)
                    <div class="flex items-center justify-between px-2.5 py-1.5 rounded-lg bg-linen-light border border-khaki">
                        <span class="text-cocoa text-[11px] font-medium">{{ [
                            'CREATED' => 'Dibuat',
                            'BOOKED' => 'Dijadwalkan',
                            'PICKED_UP' => 'Dijemput',
                            'IN_TRANSIT' => 'Dalam Perjalanan',
                            'DELIVERED' => 'Terkirim',
                        ][$st] ?? $st }}</span>
                        <span class="font-bold text-espresso font-mono">{{ $val }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Carrier Volume Chart -->
        <div class="bg-white p-5 sm:p-6 rounded-2xl border border-khaki shadow-sm">
            <h2 class="text-sm font-bold text-espresso uppercase tracking-wide mb-1">Aktivitas Mitra Logistik</h2>
            <p class="text-xs text-cocoa mb-4">Perbandingan kiriman yang ditangani tiap mitra.</p>
            @if($shipmentVolumeByCarrier->isNotEmpty())
                <div class="relative h-64">
                    <canvas id="carrierVolumeChart"></canvas>
                </div>
            @else
                <div class="flex h-64 items-center justify-center rounded-xl bg-linen-light text-sm text-camel-dark">Belum ada aktivitas armada.</div>
            @endif
        </div>

        <!-- Exception Distribution Chart -->
        <div class="bg-white p-5 sm:p-6 rounded-2xl border border-khaki shadow-sm">
            <h2 class="text-sm font-bold text-espresso uppercase tracking-wide mb-1">Kendala Operasional</h2>
            <p class="text-xs text-cocoa mb-4">Kendala aktif dikelompokkan berdasarkan penyebab.</p>
            @if($exceptionDistribution->isNotEmpty())
                <div class="relative h-52 flex items-center justify-center">
                    <canvas id="exceptionChart"></canvas>
                </div>
                <div class="mt-3 space-y-2">
                    @foreach($exceptionDistribution as $type => $count)
                        <div class="flex items-center justify-between border-b border-khaki-light pb-2 text-xs last:border-0">
                            <span class="text-cocoa">{{ [
                                'CUSTOMS_HOLD' => 'Tertahan Bea Cukai',
                                'WEATHER_DELAY' => 'Keterlambatan Cuaca',
                                'PORT_CONGESTION' => 'Kepadatan Pelabuhan',
                                'DAMAGED' => 'Barang Rusak',
                                'MISROUTED' => 'Salah Rute',
                                'DOCUMENTATION_ISSUE' => 'Masalah Dokumen',
                            ][$type] ?? ucwords(str_replace('_', ' ', strtolower($type))) }}</span>
                            <span class="font-bold text-espresso">{{ $count }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="flex h-64 items-center justify-center rounded-xl bg-linen-light text-sm text-camel-dark">Tidak ada kendala aktif.</div>
            @endif
        </div>
    </div>

    <!-- Active Shipping Corridors -->
    <section class="bg-white p-5 sm:p-6 rounded-2xl border border-khaki shadow-sm">
        <div class="mb-5 flex flex-col gap-2 border-b border-khaki-light pb-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-bold text-espresso">Rute yang Dipantau</h2>
                <p class="mt-1 text-xs text-cocoa">Ringkasan batas waktu, risiko, dan volume tiap rute.</p>
            </div>
            <span class="w-fit rounded-lg border border-khaki bg-linen-dark px-3 py-1 text-[11px] font-semibold text-cocoa-dark">Semua koridor dipantau</span>
        </div>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            @forelse($scenarios as $scenario)
                <article class="flex flex-col justify-between space-y-3 rounded-xl border border-khaki bg-linen-light p-4">
                    <div>
                        <div class="mb-2 flex items-center justify-between gap-2">
                            <span class="rounded-md bg-espresso px-2.5 py-1 font-mono text-[11px] font-bold uppercase tracking-wider text-white">{{ $scenario->route_code }}</span>
                            <span class="font-mono text-xs font-bold text-cocoa">{{ $scenario->delay_threshold_hours }} jam</span>
                        </div>
                        <h3 class="text-sm font-bold leading-tight text-espresso">{{ $scenario->name }}</h3>
                        <p class="mt-1 line-clamp-2 text-xs text-cocoa">{{ $scenario->route_description }}</p>
                    </div>
                    <div class="space-y-2 border-t border-khaki pt-3 text-xs">
                        <div class="flex items-center justify-between gap-2"><span class="text-camel-dark">Risiko utama</span><span class="text-right font-semibold text-rose-700">{{ $scenario->primary_exception }}</span></div>
                        <div class="flex items-center justify-between gap-2"><span class="text-camel-dark">Target KPI</span><span class="text-right font-semibold text-cocoa">{{ $scenario->target_kpi }}</span></div>
                        <div class="flex items-center justify-between gap-2 font-mono text-[11px]"><span class="text-camel-dark">Pengiriman / terlambat</span><span class="font-bold text-espresso">{{ $scenario->shipments_count }} / {{ $scenario->delayed_shipments_count }}</span></div>
                    </div>
                </article>
            @empty
                <p class="text-sm text-camel-dark">Belum ada skenario rute aktif.</p>
            @endforelse
        </div>
    </section>

    <!-- Recent Shipments Table -->
    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-khaki shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-sm font-bold text-espresso uppercase tracking-wide">Pembaruan Terakhir</h2>
                    <p class="text-xs text-cocoa">Status kiriman terbaru yang masuk ke sistem.</p>
                </div>
                <a href="{{ route('shipments.index') }}" class="text-xs font-semibold text-cocoa hover:text-cocoa-dark transition-colors">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-xs">
                    <thead>
                        <tr class="border-b border-khaki text-camel-dark uppercase tracking-wider text-[10px]">
                            <th class="py-3 pr-4 font-bold whitespace-nowrap">No. Pengiriman</th>
                            <th class="py-3 pr-4 font-bold whitespace-nowrap">Rute</th>
                            <th class="py-3 pr-4 font-bold whitespace-nowrap">Mitra Logistik</th>
                            <th class="py-3 pr-4 font-bold whitespace-nowrap">Status</th>
                            <th class="py-3 pr-4 font-bold whitespace-nowrap">ETA / Keterlambatan</th>
                            <th class="py-3 font-bold text-right whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-khaki-light">
                        @forelse($recentShipments as $s)
                            <tr class="hover:bg-linen-light transition-colors">
                                <td class="py-4 pr-4 font-mono font-bold text-espresso whitespace-nowrap">
                                    {{ $s->shipment_number }}
                                </td>
                                <td class="py-4 pr-4 text-cocoa whitespace-nowrap">
                                    <span class="font-semibold text-espresso">{{ $s->origin->city }}</span> &rarr; <span class="font-semibold text-espresso">{{ $s->destination->city }}</span>
                                </td>
                                <td class="py-4 pr-4 text-cocoa whitespace-nowrap">
                                    {{ $s->carrier->name }}
                                </td>
                                <td class="py-4 pr-4 whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase
                                        @if($s->status === 'DELIVERED') bg-emerald-100 text-emerald-800
                                        @elseif($s->status === 'IN_TRANSIT') bg-khaki-light text-cocoa-dark
                                        @elseif($s->status === 'PICKED_UP') bg-indigo-100 text-indigo-800
                                        @else bg-linen-dark text-espresso @endif">
                                        {{ [
                                            'CREATED' => 'DIBUAT',
                                            'BOOKED' => 'DIJADWALKAN',
                                            'PICKED_UP' => 'DIJEMPUT',
                                            'IN_TRANSIT' => 'DALAM PERJALANAN',
                                            'DELIVERED' => 'TERKIRIM',
                                        ][$s->status] ?? $s->status }}
                                    </span>
                                </td>
                                <td class="py-4 pr-4 whitespace-nowrap">
                                    @if($s->is_delayed)
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">
                                            Terlambat {{ $s->delay_hours }} jam
                                        </span>
                                    @else
                                        <span class="text-emerald-700 font-semibold text-[11px]">Tepat Waktu</span>
                                    @endif
                                </td>
                                <td class="py-4 text-right">
                                    <a href="{{ route('shipments.show', $s->id) }}"
                                        class="px-2.5 py-1 rounded-lg bg-linen-dark hover:bg-espresso hover:text-white text-[11px] font-semibold text-cocoa-dark transition-all">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 text-center text-camel-dark">Belum ada pengiriman.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('statusChart').getContext('2d');
        const data = @json(array_values($statusDistribution));
        const statusTranslations = {
            CREATED: 'Dibuat',
            BOOKED: 'Dijadwalkan',
            PICKED_UP: 'Dijemput',
            IN_TRANSIT: 'Dalam Perjalanan',
            DELIVERED: 'Terkirim'
        };
        const labels = @json(array_keys($statusDistribution)).map((status) => statusTranslations[status] ?? status);

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: [
                        '#A7F3D0', // CREATED
                        '#14B8A6', // BOOKED
                        '#0F766E', // PICKED_UP
                        '#334155', // IN_TRANSIT
                        '#6F7F5F'  // DELIVERED
                    ],
                    borderWidth: 2,
                    borderColor: '#CCFBF1'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 10,
                            font: { size: 10, family: "'Plus Jakarta Sans', sans-serif" },
                            color: '#334155'
                        }
                    }
                },
                cutout: '70%'
            }
        });

        const carrierCanvas = document.getElementById('carrierVolumeChart');
        if (carrierCanvas) {
            new Chart(carrierCanvas, {
                type: 'bar',
                data: {
                    labels: @json($shipmentVolumeByCarrier->pluck('carrier')->values()),
                    datasets: [{
                        data: @json($shipmentVolumeByCarrier->pluck('shipments')->values()),
                        backgroundColor: '#0F766E',
                        borderRadius: 8,
                        maxBarThickness: 42
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { grid: { display: false }, ticks: { color: '#334155' } },
                        y: { beginAtZero: true, ticks: { precision: 0, color: '#334155' }, grid: { color: '#99F6E4' } }
                    }
                }
            });
        }

        const exceptionCanvas = document.getElementById('exceptionChart');
        if (exceptionCanvas) {
            const exceptionTranslations = {
                CUSTOMS_HOLD: 'Tertahan Bea Cukai',
                WEATHER_DELAY: 'Keterlambatan Cuaca',
                PORT_CONGESTION: 'Kepadatan Pelabuhan',
                DAMAGED: 'Barang Rusak',
                MISROUTED: 'Salah Rute',
                DOCUMENTATION_ISSUE: 'Masalah Dokumen'
            };
            const exceptionLabels = @json($exceptionDistribution->keys()->values());
            new Chart(exceptionCanvas, {
                type: 'pie',
                data: {
                    labels: exceptionLabels.map((label) => exceptionTranslations[label] ?? label.replaceAll('_', ' ')),
                    datasets: [{
                        data: @json($exceptionDistribution->values()),
                        backgroundColor: ['#334155', '#14B8A6', '#0F766E', '#6F7F5F', '#5EEAD4', '#1E293B'],
                        borderColor: '#CCFBF1',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { boxWidth: 10, color: '#334155', font: { size: 9 } }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush
