@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
<div class="rounded-3xl border border-khaki bg-white p-6 shadow-sm sm:p-8">
    <div class="mb-6">
        <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-camel-dark mb-1">Akses Portal</p>
        <h1 class="text-2xl font-extrabold text-espresso tracking-tight">Masuk ke CargoTrace</h1>
        <p class="text-sm text-cocoa mt-1">Akses dasbor dan pantau perjalanan kargo Anda.</p>
    </div>

    <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-[11px] font-bold text-camel-dark uppercase tracking-wider mb-1.5">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                class="w-full px-3.5 py-2.5 rounded-xl border border-khaki bg-linen/40 focus:bg-white focus:border-camel focus:ring-2 focus:ring-camel/20 outline-none text-sm text-espresso placeholder:text-cocoa-light/60 transition-all @error('email') border-rose-500 @enderror"
                placeholder="nama@perusahaan.com">
            @error('email')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-[11px] font-bold text-camel-dark uppercase tracking-wider">Kata Sandi</label>
            </div>
            <input id="password" type="password" name="password" required
                class="w-full px-3.5 py-2.5 rounded-xl border border-khaki bg-linen/40 focus:bg-white focus:border-camel focus:ring-2 focus:ring-camel/20 outline-none text-sm text-espresso placeholder:text-cocoa-light/60 transition-all @error('password') border-rose-500 @enderror"
                placeholder="••••••••">
            @error('password')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between pt-1">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="remember" class="w-4 h-4 rounded border-khaki text-camel accent-[#14B8A6] focus:ring-camel/25">
                <span class="text-xs font-medium text-cocoa">Ingat saya</span>
            </label>
        </div>

        <button type="submit"
            class="w-full py-3 px-4 rounded-xl bg-camel hover:bg-camel-light text-espresso-deep font-bold text-sm shadow-sm transition-all cursor-pointer focus:outline-none focus:ring-2 focus:ring-camel/40">
            Masuk ke Sistem
        </button>
    </form>

    <div class="mt-6 pt-5 border-t border-khaki-light text-center">
        <p class="text-xs text-cocoa">
            Belum memiliki akun?
            <a href="{{ route('register') }}" class="font-bold text-camel-dark hover:text-espresso transition-colors underline underline-offset-2">Daftar sekarang</a>
        </p>
    </div>
</div>

@endsection
