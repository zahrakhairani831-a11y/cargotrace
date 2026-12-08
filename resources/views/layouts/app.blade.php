<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#F0FDFA]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') - CargoTrace Global Visibility</title>

    <!-- Google Fonts: Plus Jakarta Sans / Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Leaflet CSS for Interactive Geospatial Maps -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="h-full bg-[#F0FDFA] text-[#0F2926] flex antialiased selection:bg-[#14B8A6] selection:text-white font-sans">

    <!-- Slate sidebar with sky-blue highlights -->
    <aside class="w-64 shrink-0 bg-espresso-deep text-khaki flex flex-col justify-between min-h-screen max-h-screen overflow-y-auto border-r border-espresso-light z-40 select-none">
        <div>
            <!-- Brand Logo -->
            <div class="h-18 px-6 border-b border-[#134E4A] flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-[#14B8A6] text-[#0F2926] flex items-center justify-center font-bold shadow-md shadow-black/20">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
                    </svg>
                </div>
                <div>
                    <span class="text-base font-bold tracking-tight text-[#CCFBF1]">Cargo<span class="text-[#14B8A6]">Trace</span></span>
                    <span class="block text-[9px] uppercase tracking-widest text-[#14B8A6] font-semibold">Global Visibility</span>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="p-4 space-y-6 text-sm">
                <!-- MAIN MENU -->
                <div>
                    <div class="px-3 pb-2 text-[10px] font-bold text-[#14B8A6] uppercase tracking-wider">
                        Main Menu (Menu Utama)
                    </div>
                    <div class="space-y-1">
                        <!-- Dashboard -->
                        <a href="{{ route('dashboard') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('dashboard') ? 'bg-[#CCFBF1] text-[#0F2926] shadow-sm font-bold' : 'text-[#A7F3D0] hover:text-white hover:bg-[#134E4A]/70' }}">
                            <svg class="w-4 h-4 flex-shrink-0 {{ request()->routeIs('dashboard') ? 'text-[#14B8A6]' : 'text-[#0F766E]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                            </svg>
                            <span>Dashboard</span>
                        </a>

                        <!-- Shipments -->
                        <a href="{{ route('shipments.index') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('shipments.*') ? 'bg-[#CCFBF1] text-[#0F2926] shadow-sm font-bold' : 'text-[#A7F3D0] hover:text-white hover:bg-[#134E4A]/70' }}">
                            <svg class="w-4 h-4 flex-shrink-0 {{ request()->routeIs('shipments.*') ? 'text-[#14B8A6]' : 'text-[#0F766E]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                            <span>Shipments</span>
                        </a>

                        <!-- Global Map -->
                        <a href="{{ route('global-map') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('global-map') || request()->routeIs('tracking.*') ? 'bg-[#CCFBF1] text-[#0F2926] shadow-sm font-bold' : 'text-[#A7F3D0] hover:text-white hover:bg-[#134E4A]/70' }}">
                            <svg class="w-4 h-4 flex-shrink-0 {{ request()->routeIs('global-map') || request()->routeIs('tracking.*') ? 'text-[#14B8A6]' : 'text-[#0F766E]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>Global Map</span>
                        </a>

                        <!-- Reports -->
                        <a href="{{ route('reports.index') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('reports.*') ? 'bg-[#CCFBF1] text-[#0F2926] shadow-sm font-bold' : 'text-[#A7F3D0] hover:text-white hover:bg-[#134E4A]/70' }}">
                            <svg class="w-4 h-4 flex-shrink-0 {{ request()->routeIs('reports.*') ? 'text-[#14B8A6]' : 'text-[#0F766E]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <span>Reports</span>
                        </a>

                        <!-- Notifications -->
                        <a href="{{ route('notifications.index') }}"
                            class="flex items-center justify-between px-3 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('notifications.*') ? 'bg-[#CCFBF1] text-[#0F2926] shadow-sm font-bold' : 'text-[#A7F3D0] hover:text-white hover:bg-[#134E4A]/70' }}">
                            <div class="flex items-center gap-3">
                                <svg class="w-4 h-4 flex-shrink-0 {{ request()->routeIs('notifications.*') ? 'text-[#14B8A6]' : 'text-[#0F766E]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                                </svg>
                                <span>Notifications</span>
                            </div>
                            @php $unreadCount = auth()->user()->notifications()->where('is_read', false)->count(); @endphp
                            @if($unreadCount > 0)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#14B8A6] text-[#0F2926]">{{ $unreadCount }}</span>
                            @endif
                        </a>
                    </div>
                </div>

                <!-- ADMINISTRATION -->
                @if(auth()->user()->isAdmin() || auth()->user()->isOperator())
                    <div>
                        <div class="px-3 pb-2 text-[10px] font-bold text-[#14B8A6] uppercase tracking-wider">
                            Administration (Administrasi)
                        </div>
                        <div class="space-y-1">
                            <!-- Carriers -->
                            <a href="{{ route('carriers.index') }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('carriers.*') ? 'bg-[#CCFBF1] text-[#0F2926] shadow-sm font-bold' : 'text-[#A7F3D0] hover:text-white hover:bg-[#134E4A]/70' }}">
                                <svg class="w-4 h-4 flex-shrink-0 {{ request()->routeIs('carriers.*') ? 'text-[#14B8A6]' : 'text-[#0F766E]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                                </svg>
                                <span>Carriers</span>
                            </a>

                            <!-- Locations / Hubs -->
                            <a href="{{ route('locations.index') }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('locations.*') ? 'bg-[#CCFBF1] text-[#0F2926] shadow-sm font-bold' : 'text-[#A7F3D0] hover:text-white hover:bg-[#134E4A]/70' }}">
                                <svg class="w-4 h-4 flex-shrink-0 {{ request()->routeIs('locations.*') ? 'text-[#14B8A6]' : 'text-[#0F766E]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <span>Locations / Hubs</span>
                            </a>

                            <!-- Warehouses -->
                            <a href="{{ route('warehouses.index') }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('warehouses.*') ? 'bg-[#CCFBF1] text-[#0F2926] shadow-sm font-bold' : 'text-[#A7F3D0] hover:text-white hover:bg-[#134E4A]/70' }}">
                                <svg class="w-4 h-4 flex-shrink-0 {{ request()->routeIs('warehouses.*') ? 'text-[#14B8A6]' : 'text-[#0F766E]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                                <span>Warehouses</span>
                            </a>

                            @if(auth()->user()->isAdmin())
                                <!-- Users -->
                                <a href="{{ route('users.index') }}"
                                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('users.*') ? 'bg-[#CCFBF1] text-[#0F2926] shadow-sm font-bold' : 'text-[#A7F3D0] hover:text-white hover:bg-[#134E4A]/70' }}">
                                    <svg class="w-4 h-4 flex-shrink-0 {{ request()->routeIs('users.*') ? 'text-[#14B8A6]' : 'text-[#0F766E]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                    </svg>
                                    <span>Users</span>
                                </a>

                                <!-- Audit Logs -->
                                <a href="{{ route('audit-logs.index') }}"
                                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('audit-logs.*') ? 'bg-[#CCFBF1] text-[#0F2926] shadow-sm font-bold' : 'text-[#A7F3D0] hover:text-white hover:bg-[#134E4A]/70' }}">
                                    <svg class="w-4 h-4 flex-shrink-0 {{ request()->routeIs('audit-logs.*') ? 'text-[#14B8A6]' : 'text-[#0F766E]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    <span>Audit Logs</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @endif
            </nav>
        </div>

        <!-- Sidebar Footer / User Profile & Logout -->
        <div class="p-4 border-t border-[#134E4A] bg-[#071A18]">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center gap-2.5 overflow-hidden">
                    <div class="w-8 h-8 rounded-lg bg-[#14B8A6] text-[#0F2926] flex items-center justify-center font-bold text-xs flex-shrink-0">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-xs font-semibold text-[#CCFBF1] truncate">Trace System: {{ auth()->user()->isAdmin() ? 'Admin' : auth()->user()->name }}</p>
                        <p class="text-[10px] text-[#5EEAD4] truncate">{{ auth()->user()->email }}</p>
                    </div>
                </div>
                <span class="px-2 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider bg-[#134E4A] text-[#A7F3D0] border border-[#1E293B]">
                    {{ strtoupper(auth()->user()->role) }}
                </span>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full py-1.5 px-3 rounded-lg border border-[#134E4A] hover:bg-rose-950/40 hover:border-rose-900/60 hover:text-rose-400 text-[#5EEAD4] text-xs font-medium flex items-center justify-center gap-2 transition-all">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    <span>Log Out</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN WRAPPER -->
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        <!-- TOPBAR -->
        <header class="min-h-16 bg-white border-b border-khaki px-5 sm:px-8 py-3 flex flex-wrap items-center justify-between gap-x-6 gap-y-2 sticky top-0 z-30 shadow-xs">
            <div class="min-w-0">
                <h1 class="text-base sm:text-lg font-bold text-espresso tracking-tight">@yield('page_title', 'CargoTrace Visibility')</h1>
            </div>

            <div class="ml-auto flex items-center gap-3 sm:gap-4">
                <div class="text-xs text-cocoa font-mono hidden md:block">
                    {{ now()->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                </div>
                <!-- Role Pill -->
                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider
                    @if(auth()->user()->isAdmin()) bg-amber-100 text-amber-900 border border-amber-300
                    @elseif(auth()->user()->isOperator()) bg-[#CCFBF1] text-[#0F2926] border border-[#A7F3D0]
                    @else bg-emerald-100 text-emerald-900 border border-emerald-300 @endif">
                    {{ auth()->user()->role }} Workspace
                </span>
            </div>
        </header>

        <!-- FLASH NOTIFICATIONS -->
        <div class="px-5 sm:px-8 pt-4">
            @if(session('success'))
                <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center gap-2.5 shadow-xs">
                    <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs flex items-center gap-2.5 shadow-xs">
                    <svg class="w-4 h-4 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
        </div>

        <!-- MAIN BODY CONTENT -->
        <main class="flex-1 p-5 sm:p-6 lg:p-8">
            @yield('content')
        </main>

        <!-- FOOTER -->
        <footer class="py-3 px-5 sm:px-8 border-t border-khaki text-xs text-cocoa flex flex-wrap items-center justify-between gap-2 bg-linen-light">
            <p>CargoTrace &bull; Enterprise Global Visibility System</p>
            <p class="font-mono text-[11px] text-camel-dark">Node Status: Active &bull; SSL Secured</p>
        </footer>
    </div>

    <!-- Scripts -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @stack('scripts')
</body>
</html>
