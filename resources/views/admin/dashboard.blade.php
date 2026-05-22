@extends('layouts.admin')

@section('title', 'Dashboard - Admin')

@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 p-5 text-white">
        <div class="absolute top-0 right-0 w-24 h-24 bg-white/10 rounded-full -translate-y-6 translate-x-6"></div>
        <div class="absolute bottom-0 left-0 w-16 h-16 bg-white/5 rounded-full -translate-x-4 translate-y-4"></div>
        <div class="relative">
            <p class="text-xs font-medium text-blue-100 uppercase tracking-wider">Total Users</p>
            <p class="text-2xl font-bold mt-1">{{ number_format($stats['total_users']) }}</p>
            <div class="mt-2 flex items-center gap-1 text-[11px] text-blue-200">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                Registered users
            </div>
        </div>
    </div>
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-600 p-5 text-white">
        <div class="absolute top-0 right-0 w-24 h-24 bg-white/10 rounded-full -translate-y-6 translate-x-6"></div>
        <div class="absolute bottom-0 left-0 w-16 h-16 bg-white/5 rounded-full -translate-x-4 translate-y-4"></div>
        <div class="relative">
            <p class="text-xs font-medium text-emerald-100 uppercase tracking-wider">Total Products</p>
            <p class="text-2xl font-bold mt-1">{{ number_format($stats['total_products']) }}</p>
            <div class="mt-2 flex items-center gap-1 text-[11px] text-emerald-200">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                In catalog
                @if($stats['low_stock_products'])
                    <span class="ml-1.5 inline-flex items-center gap-1 px-1.5 py-0.5 rounded-md text-[10px] font-bold text-yellow-800 bg-yellow-200/40">
                        <span class="w-1 h-1 rounded-full bg-yellow-400 animate-pulse"></span>
                        {{ $stats['low_stock_products'] }} low
                    </span>
                @endif
            </div>
        </div>
    </div>
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-500 to-indigo-600 p-5 text-white">
        <div class="absolute top-0 right-0 w-24 h-24 bg-white/10 rounded-full -translate-y-6 translate-x-6"></div>
        <div class="absolute bottom-0 left-0 w-16 h-16 bg-white/5 rounded-full -translate-x-4 translate-y-4"></div>
        <div class="relative">
            <p class="text-xs font-medium text-indigo-100 uppercase tracking-wider">Total Orders</p>
            <p class="text-2xl font-bold mt-1">{{ number_format($stats['total_orders']) }}</p>
            @if($stats['pending_orders'])
                <div class="mt-2 flex items-center gap-1 text-[11px] text-yellow-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-yellow-300 animate-pulse"></span>
                    {{ $stats['pending_orders'] }} pending
                </div>
            @endif
        </div>
    </div>
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-yellow-500 to-orange-500 p-5 text-white">
        <div class="absolute top-0 right-0 w-24 h-24 bg-white/10 rounded-full -translate-y-6 translate-x-6"></div>
        <div class="absolute bottom-0 left-0 w-16 h-16 bg-white/5 rounded-full -translate-x-4 translate-y-4"></div>
        <div class="relative">
            <p class="text-xs font-medium text-yellow-100 uppercase tracking-wider">Revenue</p>
            <p class="text-2xl font-bold mt-1">${{ number_format($stats['total_revenue'], 2) }}</p>
            <div class="mt-2 flex items-center gap-1 text-[11px] text-yellow-200">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                Total earnings
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Recent Orders --}}
    <div class="lg:col-span-2">
        <div class="glass-card rounded-2xl overflow-hidden shadow-soft border-slate-200/50">
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    <h5 class="font-semibold text-slate-900">Recent Orders</h5>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700 transition-colors">View All</a>
            </div>
            <div>
                @if($recentOrders->isEmpty())
                    <p class="text-sm text-slate-400 text-center py-8">No orders yet.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-100">
                                    <th class="text-left py-3 px-4 font-semibold text-slate-600">Order #</th>
                                    <th class="text-left py-3 px-4 font-semibold text-slate-600">Customer</th>
                                    <th class="text-left py-3 px-4 font-semibold text-slate-600">Total</th>
                                    <th class="text-left py-3 px-4 font-semibold text-slate-600">Status</th>
                                    <th class="text-left py-3 px-4 font-semibold text-slate-600">Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($recentOrders as $order)
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="py-3 px-4 font-medium text-slate-800">{{ $order->order_number }}</td>
                                    <td class="py-3 px-4 text-slate-600">{{ $order->user->name }}</td>
                                    <td class="py-3 px-4 font-semibold text-slate-800">${{ number_format($order->total, 2) }}</td>
                                    <td class="py-3 px-4">
                                        @php
                                            $sc = ['pending' => 'text-yellow-700 bg-yellow-50 border-yellow-200', 'processing' => 'text-blue-700 bg-blue-50 border-blue-200', 'shipped' => 'text-indigo-700 bg-indigo-50 border-indigo-200', 'delivered' => 'text-emerald-700 bg-emerald-50 border-emerald-200', 'cancelled' => 'text-red-700 bg-red-50 border-red-200'];
                                        @endphp
                                        <span class="inline-flex px-2 py-0.5 rounded-lg text-xs font-semibold border {{ $sc[$order->status] ?? 'text-slate-700 bg-slate-50 border-slate-200' }}">{{ ucfirst($order->status) }}</span>
                                    </td>
                                    <td class="py-3 px-4 text-slate-500 text-xs">{{ $order->created_at->format('M d, Y') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Right Column --}}
    <div class="space-y-6">
        {{-- Recent Users --}}
        <div class="glass-card rounded-2xl overflow-hidden shadow-soft border-slate-200/50">
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <h5 class="font-semibold text-slate-900">Recent Users</h5>
                </div>
                <a href="{{ route('admin.users.index') }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700 transition-colors">View All</a>
            </div>
            <div class="divide-y divide-slate-100">
                @if($recentUsers->isEmpty())
                    <p class="text-sm text-slate-400 text-center py-6">No users yet.</p>
                @else
                    @foreach($recentUsers as $user)
                    <div class="flex items-center justify-between px-6 py-3 hover:bg-slate-50/50 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center shrink-0">
                                <span class="text-[10px] font-bold text-white">{{ substr($user->name, 0, 1) }}</span>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-slate-800">{{ $user->name }}</p>
                                <p class="text-xs text-slate-400">{{ $user->email }}</p>
                            </div>
                        </div>
                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded {{ $user->role === 'admin' ? 'text-rose-700 bg-rose-50 border border-rose-200' : 'text-slate-500 bg-slate-100' }}">{{ ucfirst($user->role) }}</span>
                    </div>
                    @endforeach
                @endif
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="glass-card rounded-2xl p-6 shadow-soft border-slate-200/50">
            <h5 class="font-semibold text-slate-900 mb-4">Quick Actions</h5>
            <div class="grid grid-cols-2 gap-3">
                <a href="{{ route('admin.products.create') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 transition-all duration-200 group border border-emerald-100">
                    <svg class="w-6 h-6 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    <span class="text-xs font-semibold">Add Product</span>
                </a>
                <a href="{{ route('admin.categories.create') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 transition-all duration-200 group border border-indigo-100">
                    <svg class="w-6 h-6 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    <span class="text-xs font-semibold">Add Category</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
