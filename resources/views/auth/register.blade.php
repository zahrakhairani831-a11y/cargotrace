@extends('layouts.auth')

@section('title', 'Register Organization')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-[#CBD5E1] p-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-[#0F172A] tracking-tight">Create Account</h1>
        <p class="text-sm text-[#475569] mt-1">Register as a cargo consignee or enterprise shipper.</p>
    </div>

    <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-xs font-semibold text-[#0F172A] uppercase tracking-wider mb-1.5">Full Name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                class="w-full px-3.5 py-2.5 rounded-xl border border-[#CBD5E1] focus:border-[#0284C7] focus:ring-2 focus:ring-[#0284C7]/20 outline-none text-sm text-[#0F172A] transition-all bg-white @error('name') border-rose-500 @enderror"
                placeholder="e.g. John Doe">
            @error('name')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="company_name" class="block text-xs font-semibold text-[#0F172A] uppercase tracking-wider mb-1.5">Company / Organization</label>
            <input id="company_name" type="text" name="company_name" value="{{ old('company_name') }}"
                class="w-full px-3.5 py-2.5 rounded-xl border border-[#CBD5E1] focus:border-[#0284C7] focus:ring-2 focus:ring-[#0284C7]/20 outline-none text-sm text-[#0F172A] transition-all bg-white"
                placeholder="e.g. PT Global Indo Tech">
        </div>

        <div>
            <label for="email" class="block text-xs font-semibold text-[#0F172A] uppercase tracking-wider mb-1.5">Work Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                class="w-full px-3.5 py-2.5 rounded-xl border border-[#CBD5E1] focus:border-[#0284C7] focus:ring-2 focus:ring-[#0284C7]/20 outline-none text-sm text-[#0F172A] transition-all bg-white @error('email') border-rose-500 @enderror"
                placeholder="name@company.com">
            @error('email')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="phone" class="block text-xs font-semibold text-[#0F172A] uppercase tracking-wider mb-1.5">Phone Number</label>
            <input id="phone" type="text" name="phone" value="{{ old('phone') }}"
                class="w-full px-3.5 py-2.5 rounded-xl border border-[#CBD5E1] focus:border-[#0284C7] focus:ring-2 focus:ring-[#0284C7]/20 outline-none text-sm text-[#0F172A] transition-all bg-white"
                placeholder="+62 812 3456 7890">
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label for="password" class="block text-xs font-semibold text-[#0F172A] uppercase tracking-wider mb-1.5">Password</label>
                <input id="password" type="password" name="password" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-[#CBD5E1] focus:border-[#0284C7] focus:ring-2 focus:ring-[#0284C7]/20 outline-none text-sm text-[#0F172A] transition-all bg-white @error('password') border-rose-500 @enderror"
                    placeholder="••••••••">
                @error('password')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-[#0F172A] uppercase tracking-wider mb-1.5">Confirm</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-[#CBD5E1] focus:border-[#0284C7] focus:ring-2 focus:ring-[#0284C7]/20 outline-none text-sm text-[#0F172A] transition-all bg-white"
                    placeholder="••••••••">
            </div>
        </div>

        <button type="submit"
            class="w-full mt-2 py-2.5 px-4 rounded-xl bg-[#0284C7] hover:bg-[#0369A1] text-white font-semibold text-sm shadow-sm transition-all focus:outline-none focus:ring-2 focus:ring-[#0284C7]/40">
            Create Customer Account
        </button>
    </form>

    <div class="mt-6 pt-5 border-t border-[#CBD5E1]/50 text-center">
        <p class="text-xs text-[#475569]">
            Already have an account?
            <a href="{{ route('login') }}" class="font-semibold text-[#0F172A] hover:text-[#0284C7] transition-colors underline">Sign in</a>
        </p>
    </div>
</div>
@endsection
