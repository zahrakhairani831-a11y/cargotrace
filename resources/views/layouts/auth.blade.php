<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Authentication') - CargoTrace</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative isolate flex min-h-screen flex-col justify-between overflow-x-hidden bg-linen text-espresso antialiased selection:bg-camel selection:text-white font-sans">

    <!-- Top Bar -->
    <header class="relative z-10 border-b border-khaki bg-white shadow-xs">
        <div class="mx-auto flex w-full max-w-6xl items-center justify-between px-4 py-3.5 sm:px-8">
            <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-camel text-espresso-deep shadow-md shadow-black/10 transition-colors group-hover:bg-camel-light">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
                    </svg>
                </div>
                <div>
                    <span class="text-lg font-bold tracking-tight text-espresso">Cargo<span class="text-camel">Trace</span></span>
                    <span class="block text-[9px] font-bold uppercase tracking-widest text-camel-dark">Global Visibility</span>
                </div>
            </a>

            <div class="hidden items-center gap-2 rounded-full border border-khaki bg-linen-light px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-espresso sm:inline-flex">
                <span class="h-2 w-2 rounded-full bg-camel"></span>
                <span>Platform Logistik &amp; Pengiriman</span>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="relative z-10 mx-auto grid w-full max-w-6xl flex-1 items-center gap-8 px-4 py-8 sm:px-8 lg:grid-cols-[minmax(0,1.1fr)_28rem] lg:gap-12 lg:py-12">
        <section class="hidden rounded-3xl bg-gradient-to-br from-espresso to-espresso-light p-8 text-white shadow-lg shadow-espresso/15 lg:block xl:p-10">
            <span class="inline-flex items-center gap-2 rounded-full border border-camel/35 bg-espresso-dark/55 px-3.5 py-1.5 text-[11px] font-bold uppercase tracking-wider text-camel-light">
                <span class="h-2 w-2 rounded-full bg-camel shadow-[0_0_10px_#14B8A6]"></span>
                Pusat Logistik Maritim &amp; Intermodal
            </span>

            <h1 class="mt-6 text-4xl font-extrabold leading-tight tracking-tight text-white xl:text-[2.65rem]">
                Setiap perjalanan kargo, <span class="text-camel-light">terpantau.</span>
            </h1>

            <p class="mt-4 max-w-lg text-sm leading-6 text-white/75 sm:text-base">
                Pantau posisi armada, status pengiriman, dan kendala operasional dari satu pusat kendali CargoTrace.
            </p>

            <div class="mt-8 grid grid-cols-3 gap-3">
                <div class="rounded-2xl border border-white/10 bg-espresso-dark/50 p-3.5">
                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-camel/20 text-camel-light">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </span>
                    <p class="mt-2.5 text-xs font-bold text-linen-light">Pelacakan langsung</p>
                    <p class="mt-0.5 text-[11px] text-white/65">Posisi armada real-time</p>
                </div>

                <div class="rounded-2xl border border-white/10 bg-espresso-dark/50 p-3.5">
                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-camel/20 text-camel-light">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </span>
                    <p class="mt-2.5 text-xs font-bold text-linen-light">Pantau status kargo</p>
                    <p class="mt-0.5 text-[11px] text-white/65">Alur kirim terstruktur</p>
                </div>

                <div class="rounded-2xl border border-white/10 bg-espresso-dark/50 p-3.5">
                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-camel/20 text-camel-light">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </span>
                    <p class="mt-2.5 text-xs font-bold text-linen-light">Kendali operasional</p>
                    <p class="mt-0.5 text-[11px] text-white/65">Deteksi kendala cepat</p>
                </div>
            </div>
        </section>

        <div class="mx-auto w-full max-w-md lg:max-w-none">
            @if(session('success'))
                <div class="mb-4 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center gap-3">
                    <svg class="w-5 h-5 flex-shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-center gap-3">
                    <svg class="w-5 h-5 flex-shrink-0 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- Bottom Footer -->
    <footer class="relative z-10 border-t border-khaki bg-linen-light/60 px-4 py-3.5 text-xs text-cocoa sm:px-8">
        <div class="mx-auto flex w-full max-w-6xl flex-wrap items-center justify-between gap-2">
            <p>&copy; {{ date('Y') }} CargoTrace &bull; Platform Visibilitas dan Pelacakan Kargo Global.</p>
            <p class="font-mono text-[11px] text-camel-dark hidden sm:block">Node Status: Active &bull; SSL Secured</p>
        </div>
    </footer>
</body>
</html>
