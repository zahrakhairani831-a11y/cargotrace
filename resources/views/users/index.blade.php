@extends('layouts.app')

@section('title', 'User Management')
@section('page_title', 'System Access & User Management')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-slate-900">User Access Control & Shipper Directory</h2>
            <p class="text-xs text-slate-500">Manage administrative credentials, logistics operators, and customer tenant permissions.</p>
        </div>
        <button type="button" onclick="document.getElementById('addUserModal').classList.remove('hidden')"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-xs transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <span>Register New User</span>
        </button>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
        <form method="GET" action="{{ route('users.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, email, or company..."
                    class="w-full px-3 py-2 rounded-xl text-xs bg-slate-50 border border-slate-200 text-slate-800 focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>

            <div>
                <select name="role" class="w-full px-3 py-2 rounded-xl text-xs bg-slate-50 border border-slate-200 text-slate-800 focus:outline-none focus:ring-1 focus:ring-blue-500">
                    <option value="">All Roles</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="operator" {{ request('role') === 'operator' ? 'selected' : '' }}>Operator</option>
                    <option value="customer" {{ request('role') === 'customer' ? 'selected' : '' }}>Customer (Shipper)</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 py-2 px-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold">Filter</button>
                <a href="{{ route('users.index') }}" class="py-2 px-3 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-600 text-xs">Reset</a>
            </div>
        </form>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-slate-500 uppercase tracking-wider text-[10px]">
                        <th class="py-3 px-4 font-bold">User</th>
                        <th class="py-3 px-4 font-bold">Email</th>
                        <th class="py-3 px-4 font-bold">Role</th>
                        <th class="py-3 px-4 font-bold">Company / Organization</th>
                        <th class="py-3 px-4 font-bold">Phone</th>
                        <th class="py-3 px-4 font-bold text-center">Consignments</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $u)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3.5 px-4 font-bold text-slate-800 flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-xs">
                                    {{ strtoupper(substr($u->name, 0, 1)) }}
                                </div>
                                <span>{{ $u->name }}</span>
                            </td>

                            <td class="py-3.5 px-4 text-slate-600 font-mono text-[11px]">
                                {{ $u->email }}
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                    @if($u->role === 'admin') bg-amber-100 text-amber-800
                                    @elseif($u->role === 'operator') bg-blue-100 text-blue-800
                                    @else bg-emerald-100 text-emerald-800 @endif">
                                    {{ $u->role }}
                                </span>
                            </td>

                            <td class="py-3.5 px-4 text-slate-700">
                                {{ $u->company_name ?? '-' }}
                            </td>

                            <td class="py-3.5 px-4 text-slate-500 font-mono text-[11px]">
                                {{ $u->phone ?? '-' }}
                            </td>

                            <td class="py-3.5 px-4 text-center font-mono font-bold text-slate-800">
                                {{ $u->shipments_count }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="p-4 border-t border-slate-200 bg-slate-50">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>

<!-- ADD USER MODAL -->
<div id="addUserModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-xs p-4 hidden">
    <div class="bg-white max-w-md w-full p-6 rounded-2xl border border-slate-200 shadow-xl space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-200">
            <h3 class="text-sm font-bold text-slate-900">Register System User</h3>
            <button type="button" onclick="document.getElementById('addUserModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-lg font-bold">&times;</button>
        </div>

        <form method="POST" action="{{ route('users.store') }}" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-slate-600 mb-1">Full Name *</label>
                <input type="text" name="name" required class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>

            <div>
                <label class="block font-bold text-slate-600 mb-1">Email Address *</label>
                <input type="email" name="email" required class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>

            <div>
                <label class="block font-bold text-slate-600 mb-1">Role *</label>
                <select name="role" required class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-1 focus:ring-blue-500">
                    <option value="customer">Customer (Shipper)</option>
                    <option value="operator">Logistics Operator</option>
                    <option value="admin">Administrator</option>
                </select>
            </div>

            <div>
                <label class="block font-bold text-slate-600 mb-1">Company / Organization</label>
                <input type="text" name="company_name" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>

            <div>
                <label class="block font-bold text-slate-600 mb-1">Phone</label>
                <input type="text" name="phone" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>

            <div>
                <label class="block font-bold text-slate-600 mb-1">Password *</label>
                <input type="password" name="password" required minlength="8" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('addUserModal').classList.add('hidden')"
                    class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold">Register</button>
            </div>
        </form>
    </div>
</div>
@endsection
