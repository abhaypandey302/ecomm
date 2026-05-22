@extends('layouts.app')

@section('title', 'My Orders - ' . config('app.name', 'Ecommerce'))

@section('content')
{{-- Breadcrumb + Header --}}
<section class="bg-gradient-to-r from-slate-50 via-white to-emerald-50/30 border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <nav class="flex items-center gap-2 text-sm text-slate-400 mb-2">
            <a href="{{ route('home') }}" class="hover:text-emerald-600 transition-colors">Home</a>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-slate-700 font-medium">My Orders</span>
        </nav>
        <h1 class="text-2xl md:text-3xl font-bold text-slate-900">My Orders</h1>
        <p class="text-sm text-slate-500 mt-1">Track and manage your orders</p>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    @if($orders->isEmpty())
        <div class="glass-card rounded-2xl p-12 shadow-soft border-slate-200/50 text-center">
            <svg class="w-16 h-16 mx-auto text-slate-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <h5 class="text-lg font-semibold text-slate-700 mb-2">No orders yet</h5>
            <p class="text-sm text-slate-400 mb-6">You haven't placed any orders yet.</p>
            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 px-6 py-2.5 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 text-white text-sm font-semibold rounded-xl transition-all duration-200 btn-premium shadow-glow">
                Start Shopping
            </a>
        </div>
    @else
        <div class="glass-card rounded-2xl overflow-hidden shadow-soft border-slate-200/50">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100">
                            <th class="text-left py-4 px-4 font-semibold text-slate-600">Order #</th>
                            <th class="text-left py-4 px-4 font-semibold text-slate-600">Date</th>
                            <th class="text-left py-4 px-4 font-semibold text-slate-600">Items</th>
                            <th class="text-left py-4 px-4 font-semibold text-slate-600">Total</th>
                            <th class="text-left py-4 px-4 font-semibold text-slate-600">Status</th>
                            <th class="text-left py-4 px-4 font-semibold text-slate-600">Payment</th>
                            <th class="py-4 px-4"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($orders as $order)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-4 px-4 font-semibold text-slate-800">{{ $order->order_number }}</td>
                            <td class="py-4 px-4 text-slate-500">{{ $order->created_at->format('M d, Y') }}</td>
                            <td class="py-4 px-4 text-slate-600">{{ $order->items()->count() }} item(s)</td>
                            <td class="py-4 px-4 font-bold text-slate-800">${{ number_format($order->total, 2) }}</td>
                            <td class="py-4 px-4">
                                @php
                                    $statusColors = [
                                        'pending' => 'text-yellow-700 bg-yellow-50 border-yellow-200',
                                        'processing' => 'text-blue-700 bg-blue-50 border-blue-200',
                                        'shipped' => 'text-indigo-700 bg-indigo-50 border-indigo-200',
                                        'delivered' => 'text-emerald-700 bg-emerald-50 border-emerald-200',
                                        'cancelled' => 'text-red-700 bg-red-50 border-red-200',
                                    ];
                                    $color = $statusColors[$order->status] ?? 'text-slate-700 bg-slate-50 border-slate-200';
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-semibold border {{ $color }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="py-4 px-4">
                                <span class="text-xs font-medium text-slate-500 capitalize">{{ $order->payment_method }}</span>
                            </td>
                            <td class="py-4 px-4 text-right">
                                <a href="{{ route('orders.show', $order) }}" class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold text-emerald-600 bg-emerald-50 hover:bg-emerald-100 rounded-lg transition-colors">
                                    View Details
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
