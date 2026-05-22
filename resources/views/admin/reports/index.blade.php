@extends('layouts.admin')

@section('title', 'Reports - Admin')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h3 class="text-lg font-bold text-slate-900">Reports</h3>
        <p class="text-sm text-slate-500">Sales and performance analytics</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="glass-card rounded-2xl p-6 shadow-soft border-slate-200/50">
        <div class="flex items-center gap-2.5 mb-5">
            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            <h5 class="font-semibold text-slate-900">Revenue Overview</h5>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div class="p-4 rounded-xl bg-gradient-to-br from-emerald-50 to-teal-50 border border-emerald-100">
                <p class="text-xs font-medium text-slate-500">Total Revenue</p>
                <p class="text-xl font-bold text-slate-900 mt-1">${{ number_format($stats['total_revenue'], 2) }}</p>
            </div>
            <div class="p-4 rounded-xl bg-gradient-to-br from-blue-50 to-indigo-50 border border-blue-100">
                <p class="text-xs font-medium text-slate-500">Total Orders</p>
                <p class="text-xl font-bold text-slate-900 mt-1">{{ number_format($stats['total_orders']) }}</p>
            </div>
            <div class="p-4 rounded-xl bg-gradient-to-br from-yellow-50 to-orange-50 border border-yellow-100">
                <p class="text-xs font-medium text-slate-500">Avg Order Value</p>
                <p class="text-xl font-bold text-slate-900 mt-1">
                    ${{ $stats['total_orders'] > 0 ? number_format($stats['total_revenue'] / $stats['total_orders'], 2) : '0.00' }}
                </p>
            </div>
            <div class="p-4 rounded-xl bg-gradient-to-br from-indigo-50 to-purple-50 border border-indigo-100">
                <p class="text-xs font-medium text-slate-500">Pending Orders</p>
                <p class="text-xl font-bold text-slate-900 mt-1">{{ number_format($stats['pending_orders']) }}</p>
            </div>
        </div>
    </div>

    <div class="glass-card rounded-2xl p-6 shadow-soft border-slate-200/50">
        <div class="flex items-center gap-2.5 mb-5">
            <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <h5 class="font-semibold text-slate-900">Orders by Status</h5>
        </div>
        @php
            $orderStatuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
            $orderCounts = [];
            foreach ($orderStatuses as $s) {
                $orderCounts[$s] = \App\Models\Order::where('status', $s)->count();
            }
            $maxCount = max($orderCounts) ?: 1;
        @endphp
        <div class="space-y-4">
            @foreach($orderStatuses as $status)
            @php
                $barColors = ['pending' => 'bg-yellow-400', 'processing' => 'bg-blue-400', 'shipped' => 'bg-indigo-400', 'delivered' => 'bg-emerald-400', 'cancelled' => 'bg-red-400'];
                $count = $orderCounts[$status];
                $pct = round(($count / $maxCount) * 100);
            @endphp
            <div>
                <div class="flex justify-between text-sm mb-1">
                    <span class="font-medium text-slate-700 capitalize">{{ $status }}</span>
                    <span class="font-semibold text-slate-900">{{ $count }}</span>
                </div>
                <div class="h-2 rounded-full bg-slate-100 overflow-hidden">
                    <div class="h-full rounded-full {{ $barColors[$status] }} transition-all duration-500" style="width: {{ $pct }}%"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<div class="glass-card rounded-2xl overflow-hidden shadow-soft border-slate-200/50">
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
        <div class="flex items-center gap-2.5">
            <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            <h5 class="font-semibold text-slate-900">Recent Orders</h5>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100">
                    <th class="text-left py-3 px-4 font-semibold text-slate-600">Order #</th>
                    <th class="text-left py-3 px-4 font-semibold text-slate-600 hidden sm:table-cell">Customer</th>
                    <th class="text-left py-3 px-4 font-semibold text-slate-600">Total</th>
                    <th class="text-left py-3 px-4 font-semibold text-slate-600">Status</th>
                    <th class="text-left py-3 px-4 font-semibold text-slate-600 hidden md:table-cell">Payment</th>
                    <th class="text-left py-3 px-4 font-semibold text-slate-600 hidden md:table-cell">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($recentOrders as $order)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="py-3 px-4 font-medium text-slate-800">{{ $order->order_number }}</td>
                    <td class="py-3 px-4 text-slate-600 hidden sm:table-cell">{{ $order->user->name }}</td>
                    <td class="py-3 px-4 font-semibold text-slate-800">${{ number_format($order->total, 2) }}</td>
                    <td class="py-3 px-4">
                        @php $sc = ['pending' => 'text-yellow-700 bg-yellow-50 border-yellow-200', 'processing' => 'text-blue-700 bg-blue-50 border-blue-200', 'shipped' => 'text-indigo-700 bg-indigo-50 border-indigo-200', 'delivered' => 'text-emerald-700 bg-emerald-50 border-emerald-200', 'cancelled' => 'text-red-700 bg-red-50 border-red-200']; @endphp
                        <span class="inline-flex px-2 py-0.5 rounded-lg text-xs font-semibold border {{ $sc[$order->status] ?? '' }}">{{ ucfirst($order->status) }}</span>
                    </td>
                    <td class="py-3 px-4 text-xs text-slate-500 capitalize hidden md:table-cell">{{ $order->payment_method }}</td>
                    <td class="py-3 px-4 text-slate-500 text-xs hidden md:table-cell">{{ $order->created_at->format('M d, Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-8 text-sm text-slate-400">No orders found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
