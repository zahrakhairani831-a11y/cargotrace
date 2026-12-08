@extends('layouts.auth')

@section('title', 'Register Organization')

@section('content')
<div class="rounded-3xl border border-khaki bg-white p-6 shadow-sm sm:p-8">
    <div class="mb-6">
        <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-camel-dark mb-1">Registrasi Mitra</p>
        <h1 class="text-2xl font-extrabold text-espresso tracking-tight">Create Account</h1>
        <p class="text-sm text-cocoa mt-1">Register as a cargo consignee or enterprise shipper.</p>
    </div>

    <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-[11px] font-bold text-camel-dark uppercase tracking-wider mb-1.5">Full Name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                class="w-full px-3.5 py-2.5 rounded-xl border border-khaki bg-linen/40 focus:bg-white focus:border-camel focus:ring-2 focus:ring-camel/20 outline-none text-sm text-espresso placeholder:text-cocoa-light/60 transition-all @error('name') border-rose-500 @enderror"
                placeholder="e.g. John Doe">
            @error('name')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="company_name" class="block text-[11px] font-bold text-camel-dark uppercase tracking-wider mb-1.5">Company / Organization</label>
            <input id="company_name" type="text" name="company_name" value="{{ old('company_name') }}"
                class="w-full px-3.5 py-2.5 rounded-xl border border-khaki bg-linen/40 focus:bg-white focus:border-camel focus:ring-2 focus:ring-camel/20 outline-none text-sm text-espresso placeholder:text-cocoa-light/60 transition-all"
                placeholder="e.g. PT Global Indo Tech">
        </div>

        <div>
            <label for="email" class="block text-[11px] font-bold text-camel-dark uppercase tracking-wider mb-1.5">Work Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                class="w-full px-3.5 py-2.5 rounded-xl border border-khaki bg-linen/40 focus:bg-white focus:border-camel focus:ring-2 focus:ring-camel/20 outline-none text-sm text-espresso placeholder:text-cocoa-light/60 transition-all @error('email') border-rose-500 @enderror"
                placeholder="name@company.com">
            @error('email')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="phone" class="block text-[11px] font-bold text-camel-dark uppercase tracking-wider mb-1.5">Phone Number</label>
            <input id="phone" type="text" name="phone" value="{{ old('phone') }}"
                class="w-full px-3.5 py-2.5 rounded-xl border border-khaki bg-linen/40 focus:bg-white focus:border-camel focus:ring-2 focus:ring-camel/20 outline-none text-sm text-espresso placeholder:text-cocoa-light/60 transition-all"
                placeholder="+62 812 3456 7890">
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label for="password" class="block text-[11px] font-bold text-camel-dark uppercase tracking-wider mb-1.5">Password</label>
                <input id="password" type="password" name="password" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-khaki bg-linen/40 focus:bg-white focus:border-camel focus:ring-2 focus:ring-camel/20 outline-none text-sm text-espresso placeholder:text-cocoa-light/60 transition-all @error('password') border-rose-500 @enderror"
                    placeholder="••••••••">
                @error('password')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-[11px] font-bold text-camel-dark uppercase tracking-wider mb-1.5">Confirm</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-khaki bg-linen/40 focus:bg-white focus:border-camel focus:ring-2 focus:ring-camel/20 outline-none text-sm text-espresso placeholder:text-cocoa-light/60 transition-all"
                    placeholder="••••••••">
            </div>
        </div>

        <button type="submit"
            class="w-full mt-2 py-3 px-4 rounded-xl bg-camel hover:bg-camel-light text-espresso-deep font-bold text-sm shadow-sm transition-all cursor-pointer focus:outline-none focus:ring-2 focus:ring-camel/40">
            Create Customer Account
        </button>
    </form>

    <div class="mt-6 pt-5 border-t border-khaki-light text-center">
        <p class="text-xs text-cocoa">
            Already have an account?
            <a href="{{ route('login') }}" class="font-bold text-camel-dark hover:text-espresso transition-colors underline underline-offset-2">Sign in</a>
        </p>
    </div>
</div>
@endsection
