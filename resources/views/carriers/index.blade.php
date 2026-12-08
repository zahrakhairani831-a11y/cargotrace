@extends('layouts.app')

@section('title', 'Carrier Fleet')
@section('page_title', 'Carrier Fleet & Maritime Operators')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-[#0F172A]">Integrated Shipping Lines & Freight Carriers</h2>
            <p class="text-xs text-[#475569]">Manage multimodal ocean and air carriers integrated with automated tracking webhooks.</p>
        </div>
        <button type="button" onclick="document.getElementById('addCarrierModal').classList.remove('hidden')"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#0F172A] hover:bg-[#020617] text-white text-xs font-bold shadow-xs transition-all">
            <svg class="w-4 h-4 text-[#0284C7]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <span>Register Carrier</span>
        </button>
    </div>

    <!-- Carriers Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach($carriers as $carrier)
            <div class="ct-card bg-white p-5 border border-[#CBD5E1] flex flex-col justify-between space-y-4">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="px-2.5 py-1 rounded-lg text-xs font-mono font-bold bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A]">
                            {{ $carrier->code }}
                        </span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                            @if($carrier->mode === 'OCEAN') bg-blue-100 text-blue-800
                            @elseif($carrier->mode === 'AIR') bg-sky-100 text-sky-800
                            @else bg-purple-100 text-purple-800 @endif">
                            {{ $carrier->mode }}
                        </span>
                    </div>

                    <h3 class="text-sm font-bold text-[#0F172A] leading-snug">{{ $carrier->name }}</h3>
                    <div class="mt-3 pt-3 border-t border-[#CBD5E1]/50 space-y-1 text-xs text-[#475569]">
                        <div class="truncate"><span class="font-semibold text-[#0F172A]">Email:</span> {{ $carrier->contact_email ?? '-' }}</div>
                        <div><span class="font-semibold text-[#0F172A]">Support:</span> {{ $carrier->contact_phone ?? '-' }}</div>
                    </div>
                </div>

                <div class="pt-3 border-t border-[#CBD5E1]/50 flex items-center justify-between text-xs">
                    <span class="text-[#475569] font-medium">Assigned Shipments:</span>
                    <span class="font-bold font-mono text-[#0F172A]">{{ $carrier->shipments_count }}</span>
                </div>
            </div>
        @endforeach
    </div>

    @if($carriers->hasPages())
        <div class="p-4 border-t border-[#CBD5E1] bg-[#F1F5F9]">
            {{ $carriers->links() }}
        </div>
    @endif
</div>

<!-- ADD CARRIER MODAL -->
<div id="addCarrierModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-xs p-4 hidden">
    <div class="ct-card bg-white max-w-md w-full p-6 border border-[#CBD5E1] shadow-xl space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-[#CBD5E1]">
            <h3 class="text-sm font-bold text-[#0F172A]">Register New Carrier Line</h3>
            <button type="button" onclick="document.getElementById('addCarrierModal').classList.add('hidden')" class="text-[#475569] hover:text-[#0F172A] text-lg font-bold">&times;</button>
        </div>

        <form method="POST" action="{{ route('carriers.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Carrier Code *</label>
                <input type="text" name="code" required placeholder="e.g. CMA-CGM, EVERGREEN"
                    class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Carrier Full Name *</label>
                <input type="text" name="name" required placeholder="e.g. CMA CGM Group"
                    class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Transport Mode *</label>
                <select name="mode" required class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                    <option value="OCEAN">OCEAN</option>
                    <option value="AIR">AIR</option>
                    <option value="LAND">LAND</option>
                    <option value="MULTIMODAL">MULTIMODAL</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Contact Email</label>
                    <input type="email" name="contact_email" placeholder="ops@carrier.com"
                        class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Phone</label>
                    <input type="text" name="contact_phone" placeholder="+65 1234 5678"
                        class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Tracking URL Template (Optional)</label>
                <input type="url" name="tracking_url_template" placeholder="https://example.com/track/{tracking_number}"
                    class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('addCarrierModal').classList.add('hidden')"
                    class="px-4 py-2 rounded-xl border border-[#CBD5E1] text-xs font-bold text-[#475569] hover:bg-[#F8FAFC]">
                    Cancel
                </button>
                <button type="submit"
                    class="px-5 py-2 rounded-xl bg-[#0F172A] hover:bg-[#020617] text-white text-xs font-bold shadow-xs">
                    Save Carrier
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
