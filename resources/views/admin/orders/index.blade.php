@extends('layouts.admin')

@section('title', 'Orders - Admin')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h3 class="text-lg font-bold text-slate-900">Orders</h3>
        <p class="text-sm text-slate-500">Manage customer orders</p>
    </div>
</div>

<div class="glass-card rounded-2xl overflow-hidden shadow-soft border-slate-200/50">
    <div class="p-5 border-b border-slate-100 bg-slate-50/50">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-xs font-medium text-slate-500 mb-1">Search</label>
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-200 bg-white text-sm text-slate-900 placeholder-slate-400 outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20" placeholder="Search by order or customer...">
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1">From</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="px-3 py-2 rounded-xl border border-slate-200 bg-white text-sm text-slate-900 outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1">To</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="px-3 py-2 rounded-xl border border-slate-200 bg-white text-sm text-slate-900 outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1">Status</label>
                <select name="status" class="px-3 py-2 rounded-xl border border-slate-200 bg-white text-sm text-slate-900 outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20">
                    <option value="">All Statuses</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 text-sm font-medium text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 rounded-xl transition-all duration-200 cursor-pointer">Filter</button>
                @if(request('search') || request('status') || request('date_from') || request('date_to'))
                    <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 text-sm font-medium text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 rounded-xl transition-all duration-200">Clear</a>
                @endif
            </div>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100">
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600">Order #</th>
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600 hidden sm:table-cell">Customer</th>
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600 hidden md:table-cell">Date</th>
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600">Total</th>
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600">Status</th>
                    <th class="text-right py-3.5 px-4 font-semibold text-slate-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($orders as $order)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="py-3 px-4 font-medium text-slate-800">{{ $order->order_number }}</td>
                    <td class="py-3 px-4 text-slate-600 hidden sm:table-cell">{{ $order->user->name }}</td>
                    <td class="py-3 px-4 text-slate-500 text-xs hidden md:table-cell">{{ $order->created_at->format('M d, Y') }}</td>
                    <td class="py-3 px-4 font-semibold text-slate-800">${{ number_format($order->total, 2) }}</td>
                    <td class="py-3 px-4">
                        @php $sc = ['pending' => 'text-yellow-700 bg-yellow-50 border-yellow-200', 'processing' => 'text-blue-700 bg-blue-50 border-blue-200', 'shipped' => 'text-indigo-700 bg-indigo-50 border-indigo-200', 'delivered' => 'text-emerald-700 bg-emerald-50 border-emerald-200', 'cancelled' => 'text-red-700 bg-red-50 border-red-200']; @endphp
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg text-xs font-semibold border {{ $sc[$order->status] ?? 'text-slate-700 bg-slate-50 border-slate-200' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $order->status === 'pending' ? 'bg-yellow-400 animate-pulse' : ($order->status === 'delivered' ? 'bg-emerald-500' : ($order->status === 'cancelled' ? 'bg-red-500' : 'bg-blue-400')) }}"></span>
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="py-3 px-4 text-right">
                        <a href="{{ route('admin.orders.show', $order) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-emerald-600 bg-emerald-50 hover:bg-emerald-100 rounded-lg transition-colors">
                            View
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-8 text-sm text-slate-400">No orders found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if(method_exists($orders, 'links'))
    <div class="px-4 py-3 border-t border-slate-100">{{ $orders->links() }}</div>
    @endif
</div>
@endsection
