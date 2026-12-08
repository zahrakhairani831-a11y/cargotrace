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
<body class="relative isolate flex min-h-screen flex-col justify-between overflow-x-hidden bg-[#0F2926] text-[#F1F5F9] antialiased selection:bg-[#0284C7] selection:text-white">

    <!-- Top Minimal Bar -->
    <header class="relative z-10 mx-auto flex w-full max-w-7xl items-center justify-between px-4 py-5 sm:px-8">
        <a href="{{ url('/') }}" class="flex items-center gap-3 group">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#0284C7] text-[#0F172A] shadow-md transition-colors group-hover:bg-[#CBD5E1]">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
                </svg>
            </div>
            <div>
                <span class="text-xl font-bold tracking-tight text-[#F1F5F9]">Cargo<span class="text-[#CBD5E1]">Trace</span></span>
                <span class="block text-[10px] font-semibold uppercase tracking-widest text-[#F1F5F9]">Platform Visibilitas Global</span>
            </div>
        </a>

        <div class="hidden rounded-full border border-[#CBD5E1]/25 bg-[#0F172A]/25 px-3 py-1.5 text-xs text-[#F1F5F9]/80 sm:block">
            <span>Platform Logistik & Pengiriman</span>
        </div>
    </header>

    <!-- Main Card Content -->
    <main class="relative z-10 mx-auto grid w-full max-w-6xl flex-1 items-center gap-8 px-4 py-6 sm:px-8 lg:grid-cols-[minmax(0,1fr)_28rem] lg:gap-16 lg:py-12">
        <section class="hidden max-w-xl text-[#F1F5F9] lg:block">
            <span class="inline-flex items-center gap-2 rounded-full border border-[#CBD5E1]/30 bg-[#0F172A]/30 px-4 py-2 text-xs font-semibold tracking-wide text-[#F1F5F9] backdrop-blur-sm">
                <span class="h-2 w-2 rounded-full bg-[#0284C7] shadow-[0_0_14px_#CBD5E1]"></span>
                Pusat Logistik Maritim & Intermodal
            </span>
            <h1 class="mt-6 text-4xl font-extrabold leading-tight tracking-tight xl:text-5xl">Setiap perjalanan kargo, <span class="text-[#CBD5E1]">terpantau.</span></h1>
            <p class="mt-5 max-w-lg text-base leading-7 text-[#F1F5F9]/75">Pantau posisi armada, status pengiriman, dan kendala operasional dari satu pusat kendali CargoTrace.</p>
            <div class="mt-8 flex flex-wrap gap-3 text-xs font-medium text-[#F1F5F9]/85">
                <span class="rounded-full border border-white/15 bg-white/10 px-3 py-2 backdrop-blur-sm">Pelacakan langsung</span>
                <span class="rounded-full border border-white/15 bg-white/10 px-3 py-2 backdrop-blur-sm">Pantau status kargo</span>
                <span class="rounded-full border border-white/15 bg-white/10 px-3 py-2 backdrop-blur-sm">Kendali operasional</span>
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
    <footer class="relative z-10 border-t border-white/10 px-4 py-4 text-center text-[11px] text-[#F1F5F9]/65 sm:px-8 sm:py-5">
        <p>&copy; {{ date('Y') }} CargoTrace &bull; Platform Visibilitas dan Pelacakan Kargo Global.</p>
    </footer>
</body>
</html>
