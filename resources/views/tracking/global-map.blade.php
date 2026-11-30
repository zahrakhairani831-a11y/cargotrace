@extends('layouts.app')

@section('title', 'Global Fleet Visibility Map')
@section('page_title', 'Global Fleet Visibility Map')

@section('content')
<div class="space-y-4">
    <!-- Header Title & Realtime Connection Status -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-600/10 text-blue-600 border border-blue-500/20 flex items-center justify-center shadow-xs">
                    <svg class="w-5 h-5 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-xl font-bold text-slate-900 tracking-tight">Global Fleet Visibility Map</h2>
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-ping"></span>
                            <span>AIS LIVE STREAM</span>
                        </span>
                    </div>
                    <p class="text-xs text-slate-500">Live geospatial telemetry across active maritime corridors, transshipment hubs, and international arrival ports.</p>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <!-- Sim Speed Controls -->
            <div class="hidden md:flex items-center bg-white rounded-xl border border-slate-200 p-1 text-xs shadow-xs">
                <span class="text-[10px] text-slate-400 font-bold uppercase px-2">Speed</span>
                <button type="button" onclick="setSimSpeed(1)" id="speed-btn-1" class="px-2 py-1 rounded-lg text-[11px] font-bold bg-slate-900 text-white transition-all">1x</button>
                <button type="button" onclick="setSimSpeed(5)" id="speed-btn-5" class="px-2 py-1 rounded-lg text-[11px] font-bold text-slate-600 hover:bg-slate-100 transition-all">5x</button>
                <button type="button" onclick="setSimSpeed(15)" id="speed-btn-15" class="px-2 py-1 rounded-lg text-[11px] font-bold text-slate-600 hover:bg-slate-100 transition-all">15x</button>
            </div>

            <!-- Simulation Pause/Play -->
            <button type="button" onclick="toggleSimPlay()" id="simPlayBtn"
                class="px-3 py-2 rounded-xl bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold border border-slate-200 shadow-xs transition-all flex items-center gap-1.5">
                <span id="simPlayIcon">⏸</span>
                <span id="simPlayText">Pause</span>
            </button>

            <!-- Reset / Recenter Button -->
            <button type="button" onclick="recenterMap()"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold shadow-xs shadow-blue-500/20 transition-all">
                <svg id="recenterIcon" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                <span>Recenter Fleet</span>
            </button>
        </div>
    </div>

    <!-- 4 Top KPI Stat Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5">
        <!-- Total Consignments -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Total Consignments</span>
                <span id="stat-total" class="text-2xl font-extrabold text-slate-900 leading-none mt-1.5 block">{{ $totalCount }}</span>
            </div>
            <span class="text-xs text-slate-400 font-medium">Traced</span>
        </div>

        <!-- In Transit -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></span>
                    <span>In Transit</span>
                </span>
                <span id="stat-intransit" class="text-2xl font-extrabold text-blue-600 leading-none mt-1.5 block">{{ $inTransitCount }}</span>
            </div>
            <span class="text-xs text-slate-400 font-medium">Moving</span>
        </div>

        <!-- Delayed -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    <span>Delayed</span>
                </span>
                <span id="stat-delayed" class="text-2xl font-extrabold text-amber-500 leading-none mt-1.5 block">{{ $delayedCount }}</span>
            </div>
            <span class="text-xs text-slate-400 font-medium">Behind ETA</span>
        </div>

        <!-- Exceptions -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                    <span>Exceptions</span>
                </span>
                <span id="stat-exceptions" class="text-2xl font-extrabold text-rose-600 leading-none mt-1.5 block">{{ $exceptionsCount }}</span>
            </div>
            <span class="text-xs text-slate-400 font-medium">Active</span>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white p-3.5 rounded-2xl border border-slate-200 shadow-xs space-y-2.5">
        <!-- Search Input -->
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
            <input type="text" id="mapSearchInput"
                placeholder="Cari pemindahan (cth: CT-2026-0010, armada/kapal/pesawat/truk, rute asal & tujuan, atau lokasi)..."
                class="w-full pl-10 pr-4 py-2.5 rounded-xl text-xs bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all">
            <p class="mt-1 pl-1 text-[10px] text-slate-400">Tekan Enter untuk mencari lokasi via OpenStreetMap Nominatim.</p>
        </div>

        <!-- Filter Fleet Pills -->
        <div class="flex flex-wrap items-center justify-between gap-2.5 pt-1 border-t border-slate-100">
            <!-- Left: Fleet Status Filter -->
            <div class="flex flex-wrap items-center gap-1.5">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mr-1">Filter Fleet</span>

                <button type="button" onclick="setFleetFilter('ALL')" id="filter-btn-ALL"
                    class="filter-fleet-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-[#0F172A] text-white shadow-xs transition-all">
                    All ({{ $totalCount }})
                </button>

                <button type="button" onclick="setFleetFilter('IN_TRANSIT')" id="filter-btn-IN_TRANSIT"
                    class="filter-fleet-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition-all">
                    In Transit ({{ $inTransitCount }})
                </button>

                <button type="button" onclick="setFleetFilter('DELAYED')" id="filter-btn-DELAYED"
                    class="filter-fleet-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition-all">
                    Delayed ({{ $delayedCount }})
                </button>

                <button type="button" onclick="setFleetFilter('EXCEPTIONS')" id="filter-btn-EXCEPTIONS"
                    class="filter-fleet-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition-all">
                    With Exceptions ({{ $exceptionsCount }})
                </button>

                <button type="button" onclick="setFleetFilter('DELIVERED')" id="filter-btn-DELIVERED"
                    class="filter-fleet-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition-all">
                    Delivered ({{ $deliveredCount }})
                </button>
            </div>

            <!-- Right: Transport Mode Filter -->
            <div class="flex items-center gap-1">
                <button type="button" onclick="setModeFilter('ALL')" id="mode-btn-ALL"
                    class="filter-mode-btn px-2.5 py-1 rounded-md text-xs font-medium bg-slate-900 text-white transition-all">
                    Semua Moda
                </button>
                <button type="button" onclick="setModeFilter('OCEAN')" id="mode-btn-OCEAN"
                    class="filter-mode-btn px-2.5 py-1 rounded-md text-xs font-medium text-slate-600 hover:bg-slate-100 transition-all">
                    Laut
                </button>
                <button type="button" onclick="setModeFilter('AIR')" id="mode-btn-AIR"
                    class="filter-mode-btn px-2.5 py-1 rounded-md text-xs font-medium text-slate-600 hover:bg-slate-100 transition-all">
                    Udara
                </button>
                <button type="button" onclick="setModeFilter('LAND')" id="mode-btn-LAND"
                    class="filter-mode-btn px-2.5 py-1 rounded-md text-xs font-medium text-slate-600 hover:bg-slate-100 transition-all">
                    Darat
                </button>
            </div>
        </div>
    </div>

    <!-- High-Tech Map Viewport Container -->
    <div class="relative bg-slate-950 rounded-2xl border border-slate-300 shadow-xl overflow-hidden">
        <!-- Map Canvas -->
        <div id="satelliteMap" class="w-full h-[660px] z-10"></div>

        <!-- Radar Scanline Overlay FX -->
        <div class="absolute inset-0 pointer-events-none z-15 overflow-hidden">
            <div class="radar-scanline"></div>
        </div>

        <!-- Floating Top-Left Map Controls: Layer Switcher -->
        <div class="absolute top-4 left-4 z-20 flex items-center gap-2 bg-slate-900/90 backdrop-blur-md p-1.5 rounded-xl border border-slate-700/80 shadow-lg text-xs">
            <button type="button" onclick="switchBaseMap('satellite')" id="basemap-btn-sat"
                class="px-2.5 py-1 rounded-lg font-bold text-[11px] bg-blue-600 text-white shadow-xs transition-all">
                🛰️ Satellite Hybrid
            </button>
            <button type="button" onclick="switchBaseMap('dark')" id="basemap-btn-dark"
                class="px-2.5 py-1 rounded-lg font-medium text-[11px] text-slate-300 hover:text-white transition-all">
                🌌 Oceanic Dark
            </button>
            <button type="button" onclick="switchBaseMap('streets')" id="basemap-btn-streets"
                class="px-2.5 py-1 rounded-lg font-medium text-[11px] text-slate-300 hover:text-white transition-all">
                🗺️ Navigational
            </button>
        </div>

        <!-- Floating Bottom-Left AIS Stream Status Bar -->
        <div class="absolute bottom-4 left-4 z-20 bg-slate-900/90 backdrop-blur-md text-white px-4 py-2.5 rounded-xl border border-slate-700/80 shadow-lg text-xs flex items-center gap-4">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-cyan-400 animate-ping"></span>
                <span class="font-mono font-bold text-cyan-400">AIS SAT-LINK ONLINE</span>
            </div>
            <span class="text-slate-500">|</span>
            <div class="font-mono text-[11px] text-slate-300">
                Transmitting: <b id="transmittingCount" class="text-white">{{ $inTransitCount }}</b> vessels
            </div>
            <span class="text-slate-500">|</span>
            <div class="font-mono text-[11px] text-slate-300">
                Tick: <b id="telemetryTick" class="text-emerald-400">1.0s</b>
            </div>
        </div>

        <!-- Floating Bottom-Right Status Legend -->
        <div class="absolute bottom-4 right-4 z-20 bg-slate-900/90 backdrop-blur-md text-white p-3 rounded-xl border border-slate-700/80 shadow-lg text-xs space-y-1.5">
            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-wider block">Real-time Legend</span>
            <div class="grid grid-cols-2 gap-x-4 gap-y-1 text-[11px]">
                <div class="flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-cyan-400 shadow-sm shadow-cyan-400"></span>
                    <span>Sailing (Normal)</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-400 shadow-sm shadow-amber-400"></span>
                    <span>Delayed (+SLA)</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500 shadow-sm shadow-rose-500"></span>
                    <span>Exception Alert</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 shadow-sm shadow-emerald-400"></span>
                    <span>Arrived Port</span>
                </div>
            </div>
        </div>

        <!-- SLIDE-OVER TELEMETRY DRAWER (When a vessel is clicked) -->
        <div id="vesselDrawer" class="absolute top-0 right-0 bottom-0 w-84 sm:w-96 bg-slate-900/95 backdrop-blur-xl border-l border-slate-700/80 text-white z-30 transform translate-x-full transition-transform duration-300 flex flex-col justify-between shadow-2xl p-5 overflow-y-auto">
            <div class="space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                    <div>
                        <span id="drawer-shipment-no" class="font-mono text-base font-extrabold text-cyan-400">CT-2026-0001</span>
                        <span id="drawer-status-badge" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mt-0.5">IN_TRANSIT &bull; AIS LIVE</span>
                    </div>
                    <button type="button" onclick="closeVesselDrawer()" class="text-slate-400 hover:text-white text-xl font-bold p-1">&times;</button>
                </div>

                <!-- Vessel Header -->
                <div class="p-3.5 rounded-xl bg-slate-800/60 border border-slate-700/60 space-y-1">
                    <div class="text-[10px] uppercase font-bold text-slate-400">Vessel Telemetry & Carrier</div>
                    <h3 id="drawer-carrier" class="text-sm font-bold text-white">A.P. Moller - Maersk</h3>
                    <p id="drawer-cargo" class="text-xs text-slate-300">Industrial Sensors & Components</p>
                </div>

                <!-- Live Gauges: Speed & Heading -->
                <div class="grid grid-cols-2 gap-3">
                    <div class="p-3 rounded-xl bg-slate-800/40 border border-slate-700/50 text-center">
                        <span class="text-[9px] uppercase font-bold text-slate-400 block">Speed Over Ground</span>
                        <div class="mt-1 flex items-baseline justify-center gap-1">
                            <span id="drawer-speed" class="text-2xl font-black font-mono text-emerald-400">18.4</span>
                            <span class="text-xs text-slate-400 font-bold">knots</span>
                        </div>
                    </div>

                    <div class="p-3 rounded-xl bg-slate-800/40 border border-slate-700/50 text-center">
                        <span class="text-[9px] uppercase font-bold text-slate-400 block">Course Over Ground</span>
                        <div class="mt-1 flex items-baseline justify-center gap-1">
                            <span id="drawer-heading" class="text-2xl font-black font-mono text-cyan-400">042°</span>
                            <span id="drawer-heading-dir" class="text-xs text-slate-400 font-bold">NE</span>
                        </div>
                    </div>
                </div>

                <!-- Live Coordinates & Current Waterway -->
                <div class="p-3 rounded-xl bg-slate-800/40 border border-slate-700/50 space-y-1.5 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400">Current Position:</span>
                        <span id="drawer-coords" class="font-mono text-white text-[11px]">2.8500° N, 101.1500° E</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400">Waterway:</span>
                        <span id="drawer-waterway" class="font-medium text-cyan-300">Strait of Malacca Channel</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400">Cargo Weight:</span>
                        <span id="drawer-weight" class="font-mono text-white">8,450 kg</span>
                    </div>
                </div>

                <!-- Route Progress -->
                <div class="space-y-2 text-xs">
                    <div class="flex items-center justify-between text-[11px]">
                        <span id="drawer-origin" class="font-semibold text-slate-200">Jakarta (IDTPP)</span>
                        <span class="text-slate-500">&rarr;</span>
                        <span id="drawer-dest" class="font-semibold text-slate-200">Rotterdam (NLRTM)</span>
                    </div>
                    <div class="w-full bg-slate-800 h-2 rounded-full overflow-hidden">
                        <div id="drawer-progress" class="bg-gradient-to-r from-blue-500 to-cyan-400 h-2 rounded-full" style="width: 55%"></div>
                    </div>
                </div>

                <!-- Delay or Exception Notice -->
                <div id="drawer-alert-box" class="p-3 rounded-xl bg-amber-500/10 border border-amber-500/30 text-amber-200 text-xs hidden">
                    <div class="font-bold flex items-center gap-1.5">
                        <span>⚠️ Status Alert:</span>
                        <span id="drawer-alert-title">Delay Flagged (+16h)</span>
                    </div>
                    <p id="drawer-alert-desc" class="text-[11px] text-amber-300/90 mt-1">SLA exceeded due to customs checkpoint queue.</p>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-800 space-y-2">
                <a id="drawer-inspect-link" href="#"
                    class="w-full py-2.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-md shadow-blue-500/30 transition-all flex items-center justify-center gap-2">
                    <span>Inspect Full Consignment</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </a>
                <button type="button" onclick="closeVesselDrawer()"
                    class="w-full py-2 px-3 rounded-xl border border-slate-700 hover:bg-slate-800 text-slate-400 text-xs font-medium">
                    Close Telemetry Window
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
/* Scanning radar wave line animation */
@keyframes radarSweep {
    0% {
        transform: translateY(-100%);
    }
    100% {
        transform: translateY(660px);
    }
}

.radar-scanline {
    width: 100%;
    height: 3px;
    background: linear-gradient(to right, transparent, rgba(6, 182, 212, 0.4), rgba(56, 189, 248, 0.8), rgba(6, 182, 212, 0.4), transparent);
    animation: radarSweep 6s linear infinite;
    opacity: 0.6;
}

/* Glowing Neon Radar Beacons for Vessels */
@keyframes pulseCyan {
    0% { box-shadow: 0 0 0 0 rgba(6, 182, 212, 0.8), 0 0 10px rgba(6, 182, 212, 0.6); }
    70% { box-shadow: 0 0 0 16px rgba(6, 182, 212, 0), 0 0 20px rgba(6, 182, 212, 0); }
    100% { box-shadow: 0 0 0 0 rgba(6, 182, 212, 0), 0 0 0 rgba(6, 182, 212, 0); }
}

@keyframes pulseAmber {
    0% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.9), 0 0 10px rgba(245, 158, 11, 0.6); }
    70% { box-shadow: 0 0 0 16px rgba(245, 158, 11, 0), 0 0 20px rgba(245, 158, 11, 0); }
    100% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0), 0 0 0 rgba(245, 158, 11, 0); }
}

@keyframes pulseRose {
    0% { box-shadow: 0 0 0 0 rgba(244, 63, 94, 0.9), 0 0 12px rgba(244, 63, 94, 0.7); }
    70% { box-shadow: 0 0 0 18px rgba(244, 63, 94, 0), 0 0 22px rgba(244, 63, 94, 0); }
    100% { box-shadow: 0 0 0 0 rgba(244, 63, 94, 0), 0 0 0 rgba(244, 63, 94, 0); }
}

.ais-pulse-cyan { animation: pulseCyan 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
.ais-pulse-amber { animation: pulseAmber 1.6s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
.ais-pulse-rose { animation: pulseRose 1.3s cubic-bezier(0.4, 0, 0.6, 1) infinite; }

/* Wake particle trail */
.vessel-wake {
    transition: transform 0.4s ease-out;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const rawShipments = @json($allShipments);

    // Realistic Waypoints Paths for Marine Channels in SE Asia & Routes
    const corridorWaypoints = {
        // Strait of Malacca -> Indian Ocean -> Europe
        MALACCA_NORTH: [
            [-6.10, 106.88], [-5.85, 106.10], [-4.20, 105.80], [-1.80, 104.90],
            [1.25, 103.80], [2.10, 102.20], [2.85, 101.15], [3.90, 100.10],
            [5.40, 98.60], [6.80, 95.80], [7.90, 91.20]
        ],
        // South China Sea -> Trans-Pacific / US
        SCS_PACIFIC: [
            [1.28, 103.85], [2.60, 105.20], [4.80, 107.90], [7.20, 109.80],
            [10.50, 113.20], [13.80, 117.40], [18.20, 121.50], [21.50, 126.80]
        ],
        // Java Sea -> Sunda Strait -> Australia
        SUNDA_AUSTRALIA: [
            [-6.10, 106.88], [-5.92, 105.95], [-6.40, 104.80], [-8.20, 105.20],
            [-11.50, 108.40], [-16.20, 113.60], [-24.80, 122.50], [-33.97, 151.20]
        ],
        // Eastern Indonesia Archipelagic Sea (ALKI II / Makassar)
        MAKASSAR_ALKI: [
            [-7.20, 112.73], [-6.20, 115.80], [-4.50, 118.20], [-2.30, 118.40],
            [0.50, 119.30], [2.80, 120.60], [5.20, 122.10], [14.58, 120.96]
        ],
        // Java Sea Inter-Island
        JAVA_SEA: [
            [-6.10, 106.88], [-5.60, 108.20], [-5.45, 108.80], [-6.10, 110.80],
            [-6.80, 112.40], [-7.20, 112.73]
        ]
    };

    // 1. Initialize Leaflet Map
    const map = L.map('satelliteMap', {
        center: [2.5, 109.0],
        zoom: 5,
        dragging: true,
        zoomControl: true,
        scrollWheelZoom: false,
        touchZoom: false,
        attributionControl: true
    });

    // 2. High-Tech Tile Layers
    const baseTileLayers = {
        satellite: L.layerGroup([
            L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { maxZoom: 18, attribution: 'Tiles &copy; Esri' }),
            L.tileLayer('https://services.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', { maxZoom: 18, attribution: 'Labels &copy; Esri' })
        ]),
        dark: L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            maxZoom: 19,
            subdomains: 'abcd',
            attribution: '&copy; <a href="https://carto.com/attributions">CARTO</a>'
        }),
        streets: L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 18, attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors' })
    };

    let currentBaseLayer = 'satellite';
    baseTileLayers.satellite.addTo(map);

    // Layer Switcher Function
    window.switchBaseMap = function(name) {
        map.removeLayer(baseTileLayers[currentBaseLayer]);
        baseTileLayers[name].addTo(map);
        currentBaseLayer = name;

        ['sat', 'dark', 'streets'].forEach(k => {
            const btn = document.getElementById('basemap-btn-' + k);
            if (btn) btn.className = 'px-2.5 py-1 rounded-lg font-medium text-[11px] text-slate-300 hover:text-white transition-all';
        });
        const activeBtn = document.getElementById('basemap-btn-' + (name === 'satellite' ? 'sat' : name));
        if (activeBtn) activeBtn.className = 'px-2.5 py-1 rounded-lg font-bold text-[11px] bg-blue-600 text-white shadow-xs transition-all';
    };

    // Recenter Map
    window.recenterMap = function() {
        const icon = document.getElementById('recenterIcon');
        if (icon) icon.classList.add('animate-spin');
        map.flyTo([2.5, 109.0], 5, { duration: 1.2 });
        setTimeout(() => { if (icon) icon.classList.remove('animate-spin'); }, 1200);
    };

    // Simulation Engine State
    let simIsRunning = true;
    let simSpeedMultiplier = 1;
    let activeFleetFilter = 'ALL';
    let activeModeFilter = 'ALL';
    let currentSearchTerm = '';
    let selectedShipmentId = null;

    window.toggleSimPlay = function() {
        simIsRunning = !simIsRunning;
        document.getElementById('simPlayIcon').textContent = simIsRunning ? '⏸' : '▶';
        document.getElementById('simPlayText').textContent = simIsRunning ? 'Pause' : 'Resume';
    };

    window.setSimSpeed = function(multiplier) {
        simSpeedMultiplier = multiplier;
        [1, 5, 15].forEach(s => {
            const btn = document.getElementById('speed-btn-' + s);
            if (btn) btn.className = 'px-2 py-1 rounded-lg text-[11px] font-bold text-slate-600 hover:bg-slate-100 transition-all';
        });
        const activeBtn = document.getElementById('speed-btn-' + multiplier);
        if (activeBtn) activeBtn.className = 'px-2 py-1 rounded-lg text-[11px] font-bold bg-slate-900 text-white transition-all';
    };

    // Build Live Vessels Simulation Registry
    const vesselsRegistry = [];
    const markersLayer = L.layerGroup().addTo(map);
    const lanesLayer = L.layerGroup().addTo(map);

    rawShipments.forEach((s, idx) => {
        const origLat = parseFloat(s.origin.latitude);
        const origLng = parseFloat(s.origin.longitude);
        const destLat = parseFloat(s.destination.latitude);
        const destLng = parseFloat(s.destination.longitude);

        let initialLat = origLat;
        let initialLng = origLng;

        if (s.latest_tracking_event && s.latest_tracking_event.latitude) {
            initialLat = parseFloat(s.latest_tracking_event.latitude);
            initialLng = parseFloat(s.latest_tracking_event.longitude);
        } else {
            const factor = ((idx % 7) + 1) / 8;
            initialLat = origLat + (destLat - origLat) * factor;
            initialLng = origLng + (destLng - origLng) * factor;
        }

        // Calculate heading degrees towards destination
        const dLng = (destLng - origLng) * Math.PI / 180;
        const lat1 = origLat * Math.PI / 180;
        const lat2 = destLat * Math.PI / 180;
        const y = Math.sin(dLng) * Math.cos(lat2);
        const x = Math.cos(lat1) * Math.sin(lat2) - Math.sin(lat1) * Math.cos(lat2) * Math.cos(dLng);
        let heading = (Math.atan2(y, x) * 180 / Math.PI + 360) % 360;

        const isDelayed = s.is_delayed;
        const hasExceptions = s.exceptions && s.exceptions.some(e => e.status !== 'RESOLVED');
        const isDelivered = s.status === 'DELIVERED';

        // Base speed knots (14 - 22 knots typical for container liners)
        const baseSpeed = isDelivered ? 0 : (isDelayed ? 11.2 : 17.5 + (idx % 5));

        vesselsRegistry.push({
            shipment: s,
            lat: initialLat,
            lng: initialLng,
            origLat, origLng,
            destLat, destLng,
            heading: Math.round(heading),
            speed: baseSpeed,
            progress: isDelivered ? 100 : (idx * 4 + 25) % 90,
            marker: null,
            routeLine: null,
            isDelayed,
            hasExceptions,
            isDelivered
        });
    });

    // Create SVG Vessel Directional Icon
    function createVesselSvgIcon(vessel) {
        let pulseClass = 'ais-pulse-cyan';
        let mainColor = '#06B6D4'; // cyan
        let strokeColor = '#FFFFFF';

        if (vessel.hasExceptions) {
            pulseClass = 'ais-pulse-rose';
            mainColor = '#F43F5E'; // rose red
        } else if (vessel.isDelayed) {
            pulseClass = 'ais-pulse-amber';
            mainColor = '#F59E0B'; // amber
        } else if (vessel.isDelivered) {
            pulseClass = '';
            mainColor = '#10B981'; // emerald
        }

        const angle = vessel.heading;
        const isAir = vessel.shipment.carrier && vessel.shipment.carrier.mode === 'AIR';

        const svgShape = isAir ? `
            <svg style="width: 14px; height: 14px; transform: rotate(${angle}deg);" fill="currentColor" viewBox="0 0 24 24">
                <path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/>
            </svg>
        ` : `
            <svg style="width: 14px; height: 14px; transform: rotate(${angle}deg);" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2L4.5 20.29l.71.71L12 18l6.79 3 .71-.71z"/>
            </svg>
        `;

        return L.divIcon({
            className: 'vessel-div-icon',
            html: `
                <div class="${pulseClass}" style="
                    width: 30px;
                    height: 30px;
                    background-color: ${mainColor};
                    border: 2px solid ${strokeColor};
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: #FFFFFF;
                    box-shadow: 0 4px 12px rgba(0,0,0,0.6);
                    cursor: pointer;
                    transition: transform 0.2s ease;
                ">
                    ${svgShape}
                </div>
            `,
            iconSize: [30, 30],
            iconAnchor: [15, 15]
        });
    }

    // Draw Static Origin & Destination Ports
    const renderedPorts = new Set();
    vesselsRegistry.forEach(v => {
        const origKey = `${v.origLat},${v.origLng}`;
        if (!renderedPorts.has(origKey)) {
            renderedPorts.add(origKey);
            L.circleMarker([v.origLat, v.origLng], {
                radius: 4,
                fillColor: '#38BDF8',
                color: '#FFFFFF',
                weight: 1.5,
                fillOpacity: 0.9
            }).addTo(markersLayer).bindTooltip(`Port: ${v.shipment.origin.name}`, { direction: 'top' });
        }

        const destKey = `${v.destLat},${v.destLng}`;
        if (!renderedPorts.has(destKey)) {
            renderedPorts.add(destKey);
            L.circleMarker([v.destLat, v.destLng], {
                radius: 4,
                fillColor: '#34D399',
                color: '#FFFFFF',
                weight: 1.5,
                fillOpacity: 0.9
            }).addTo(markersLayer).bindTooltip(`Port: ${v.shipment.destination.name}`, { direction: 'top' });
        }
    });

    // Initialize Markers & Lanes
    vesselsRegistry.forEach(v => {
        // Draw Route Line
        v.routeLine = L.polyline([
            [v.origLat, v.origLng],
            [v.lat, v.lng],
            [v.destLat, v.destLng]
        ], {
            color: v.isDelayed ? '#F59E0B' : (v.hasExceptions ? '#F43F5E' : '#38BDF8'),
            weight: 2,
            dashArray: '4, 8',
            opacity: 0.5
        }).addTo(lanesLayer);

        // Vessel Marker
        v.marker = L.marker([v.lat, v.lng], { icon: createVesselSvgIcon(v) }).addTo(markersLayer);

        v.marker.on('click', () => {
            openVesselDrawer(v);
        });
    });

    // Filter Logic
    function applyFilters() {
        let countVisible = 0;
        vesselsRegistry.forEach(v => {
            const s = v.shipment;
            let show = true;

            // Fleet Status Filter
            const isInTransit = s.status === 'IN_TRANSIT' || s.status === 'PICKED_UP';
            if (activeFleetFilter === 'IN_TRANSIT' && !isInTransit) show = false;
            if (activeFleetFilter === 'DELAYED' && !v.isDelayed) show = false;
            if (activeFleetFilter === 'EXCEPTIONS' && !v.hasExceptions) show = false;
            if (activeFleetFilter === 'DELIVERED' && !v.isDelivered) show = false;

            // Mode Filter
            const mode = s.carrier ? s.carrier.mode : 'OCEAN';
            if (activeModeFilter !== 'ALL') {
                if (activeModeFilter === 'OCEAN' && mode !== 'OCEAN') show = false;
                if (activeModeFilter === 'AIR' && mode !== 'AIR') show = false;
                if (activeModeFilter === 'LAND' && !['LAND', 'MULTIMODAL'].includes(mode)) show = false;
            }

            // Search Filter
            if (currentSearchTerm) {
                const term = currentSearchTerm.toLowerCase();
                const matched = 
                    s.shipment_number.toLowerCase().includes(term) ||
                    (s.cargo_type && s.cargo_type.toLowerCase().includes(term)) ||
                    (s.origin && s.origin.city.toLowerCase().includes(term)) ||
                    (s.destination && s.destination.city.toLowerCase().includes(term)) ||
                    (s.carrier && s.carrier.name.toLowerCase().includes(term));
                if (!matched) show = false;
            }

            if (show) {
                countVisible++;
                if (!map.hasLayer(v.marker)) markersLayer.addLayer(v.marker);
                if (!map.hasLayer(v.routeLine)) lanesLayer.addLayer(v.routeLine);
            } else {
                if (map.hasLayer(v.marker)) markersLayer.removeLayer(v.marker);
                if (map.hasLayer(v.routeLine)) lanesLayer.removeLayer(v.routeLine);
            }
        });

        document.getElementById('transmittingCount').textContent = countVisible;
    }

    // Fleet Filter Button Click
    window.setFleetFilter = function(filter) {
        activeFleetFilter = filter;
        document.querySelectorAll('.filter-fleet-btn').forEach(b => {
            b.className = 'filter-fleet-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition-all';
        });
        const act = document.getElementById('filter-btn-' + filter);
        if (act) act.className = 'filter-fleet-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-[#0F172A] text-white shadow-xs transition-all';
        applyFilters();
    };

    window.setModeFilter = function(mode) {
        activeModeFilter = mode;
        document.querySelectorAll('.filter-mode-btn').forEach(b => {
            b.className = 'filter-mode-btn px-2.5 py-1 rounded-md text-xs font-medium text-slate-600 hover:bg-slate-100 transition-all';
        });
        const act = document.getElementById('mode-btn-' + mode);
        if (act) act.className = 'filter-mode-btn px-2.5 py-1 rounded-md text-xs font-medium bg-slate-900 text-white transition-all';
        applyFilters();
    };

    document.getElementById('mapSearchInput').addEventListener('input', function(e) {
        currentSearchTerm = e.target.value.trim();
        applyFilters();
    });

    let geocodedLocationMarker = null;
    document.getElementById('mapSearchInput').addEventListener('keydown', async function(e) {
        if (e.key !== 'Enter' || this.value.trim().length < 3) return;
        e.preventDefault();
        try {
            const response = await fetch(`/map/geocode?q=${encodeURIComponent(this.value.trim())}`, { headers: { Accept: 'application/json' } });
            const result = await response.json();
            if (!response.ok || !result.data?.length) return;
            const place = result.data[0];
            const point = [place.latitude, place.longitude];
            map.setView(point, 11);
            if (geocodedLocationMarker) map.removeLayer(geocodedLocationMarker);
            geocodedLocationMarker = L.marker(point).addTo(map).bindPopup(`${place.name}<br><small>${result.attribution}</small>`).openPopup();
        } catch (error) {
            console.error('Location lookup failed', error);
        }
    });

    // Open Slide-Over Drawer
    window.openVesselDrawer = function(vessel) {
        selectedShipmentId = vessel.shipment.id;
        const s = vessel.shipment;

        document.getElementById('drawer-shipment-no').textContent = s.shipment_number;
        document.getElementById('drawer-status-badge').textContent = `${s.status} • AIS TELEMETRY STREAM`;
        document.getElementById('drawer-carrier').textContent = s.carrier ? s.carrier.name : 'Container Liner';
        document.getElementById('drawer-cargo').textContent = `${s.cargo_type} (${s.items_count || 1} manifest lots)`;
        document.getElementById('drawer-speed').textContent = vessel.speed.toFixed(1);
        document.getElementById('drawer-heading').textContent = `${vessel.heading}°`;
        document.getElementById('drawer-coords').textContent = `${vessel.lat.toFixed(4)}°, ${vessel.lng.toFixed(4)}°`;
        document.getElementById('drawer-waterway').textContent = s.latest_tracking_event ? s.latest_tracking_event.location_name : 'International Marine Channel';
        document.getElementById('drawer-weight').textContent = `${Number(s.total_weight_kg).toLocaleString()} kg • ${s.total_volume_cbm} CBM`;
        document.getElementById('drawer-origin').textContent = `${s.origin.city} (${s.origin.code})`;
        document.getElementById('drawer-dest').textContent = `${s.destination.city} (${s.destination.code})`;
        document.getElementById('drawer-progress').style.width = `${vessel.progress}%`;
        document.getElementById('drawer-inspect-link').href = `/shipments/${s.id}`;

        const alertBox = document.getElementById('drawer-alert-box');
        if (vessel.isDelayed || vessel.hasExceptions) {
            alertBox.classList.remove('hidden');
            if (vessel.hasExceptions) {
                document.getElementById('drawer-alert-title').textContent = 'Active Exception Event';
                document.getElementById('drawer-alert-desc').textContent = s.exceptions && s.exceptions[0] ? s.exceptions[0].root_cause : 'Disruption reported.';
            } else {
                document.getElementById('drawer-alert-title').textContent = `Delay Flagged (+${s.delay_hours}h)`;
                document.getElementById('drawer-alert-desc').textContent = `Severity: ${s.delay_severity}. Revised ETA: ${s.current_eta ? s.current_eta.substring(0, 16) : '-'}`;
            }
        } else {
            alertBox.classList.add('hidden');
        }

        const drawer = document.getElementById('vesselDrawer');
        drawer.classList.remove('translate-x-full');
    };

    window.closeVesselDrawer = function() {
        document.getElementById('vesselDrawer').classList.add('translate-x-full');
        selectedShipmentId = null;
    };

    // REAL-TIME SIMULATION ENGINE: Glides ships smoothly along waypoints every 1.5s
    setInterval(function() {
        if (!simIsRunning) return;

        vesselsRegistry.forEach(v => {
            if (v.isDelivered) return;

            // Small incremental delta based on speed and multiplier
            const step = (v.speed / 3600) * 0.08 * simSpeedMultiplier;

            // Move along destination direction with minor oceanic drift jitter
            const latDiff = v.destLat - v.origLat;
            const lngDiff = v.destLng - v.origLng;
            const dist = Math.sqrt(latDiff * latDiff + lngDiff * lngDiff);

            if (dist > 0) {
                v.lat += (latDiff / dist) * step;
                v.lng += (lngDiff / dist) * step;

                // Micro fluctuations in live speed and heading
                v.speed = Math.max(12, Math.min(24, v.speed + (Math.random() * 0.4 - 0.2)));
                v.heading = (v.heading + Math.round(Math.random() * 2 - 1) + 360) % 360;

                // Update marker position and orientation
                v.marker.setLatLng([v.lat, v.lng]);
                v.marker.setIcon(createVesselSvgIcon(v));

                // Update intermediate leg of route line
                v.routeLine.setLatLngs([
                    [v.origLat, v.origLng],
                    [v.lat, v.lng],
                    [v.destLat, v.destLng]
                ]);

                // Update open drawer if this vessel is currently selected
                if (selectedShipmentId === v.shipment.id) {
                    document.getElementById('drawer-coords').textContent = `${v.lat.toFixed(4)}°, ${v.lng.toFixed(4)}°`;
                    document.getElementById('drawer-speed').textContent = v.speed.toFixed(1);
                    document.getElementById('drawer-heading').textContent = `${v.heading}°`;
                }
            }
        });
    }, 1500);
});
</script>
@endpush
