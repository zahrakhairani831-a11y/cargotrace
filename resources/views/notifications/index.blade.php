@extends('layouts.app')

@section('title', 'Notifications')
@section('page_title', 'Customer & Operational Notifications')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-[#0F172A]">Consignment Status & Exception Alerts</h2>
            <p class="text-xs text-[#475569]">Real-time operational alerts for milestone events, status transitions, and exception holds.</p>
        </div>
    </div>

    <!-- Notifications List -->
    <div class="ct-card bg-white border border-[#CBD5E1] overflow-hidden">
        <div class="divide-y divide-[#CBD5E1]/50">
            @forelse($notifications as $notif)
                <div class="p-5 flex items-start justify-between gap-4 transition-colors {{ $notif->is_read ? 'bg-white' : 'bg-[#F1F5F9]' }}">
                    <div class="flex items-start gap-3">
                        <div class="p-2 rounded-xl mt-0.5
                            @if($notif->type === 'EXCEPTION_LOGGED' || $notif->type === 'DELAY_ALERT') bg-rose-100 text-rose-700
                            @elseif($notif->type === 'STATUS_UPDATE') bg-blue-100 text-blue-700
                            @else bg-[#F1F5F9] text-[#0F172A] border border-[#CBD5E1] @endif">
                            @if($notif->type === 'EXCEPTION_LOGGED' || $notif->type === 'DELAY_ALERT')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                </svg>
                            @else
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            @endif
                        </div>

                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <h4 class="text-sm font-bold text-[#0F172A]">{{ $notif->title }}</h4>
                                @if(!$notif->is_read)
                                    <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                @endif
                            </div>
                            <p class="text-xs text-[#475569] leading-relaxed">{{ $notif->message }}</p>
                            <div class="flex items-center gap-3 text-[11px] text-[#475569]/80 pt-1">
                                <span class="font-mono">{{ $notif->created_at->diffForHumans() }}</span>
                                @if($notif->shipment)
                                    <span>&bull;</span>
                                    <a href="{{ route('shipments.show', $notif->shipment) }}" class="font-bold text-[#0284C7] hover:underline">
                                        View {{ $notif->shipment->shipment_number }} &rarr;
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if(!$notif->is_read)
                        <form method="POST" action="{{ route('notifications.read', $notif) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                class="px-3 py-1.5 rounded-lg border border-[#CBD5E1] hover:bg-[#F8FAFC] text-xs font-semibold text-[#475569] whitespace-nowrap transition-all">
                                Mark as Read
                            </button>
                        </form>
                    @endif
                </div>
            @empty
                <div class="p-12 text-center text-[#475569]">
                    <svg class="w-12 h-12 mx-auto text-[#CBD5E1] mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                    </svg>
                    <p class="text-sm font-bold text-[#0F172A]">No notifications</p>
                    <p class="text-xs text-[#475569] mt-1">Your notification box is completely clear.</p>
                </div>
            @endforelse
        </div>

        @if($notifications->hasPages())
            <div class="p-4 border-t border-[#CBD5E1] bg-[#F1F5F9]">
                {{ $notifications->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
