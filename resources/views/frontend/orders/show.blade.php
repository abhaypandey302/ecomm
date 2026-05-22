@extends('layouts.app')

@section('title', 'Order ' . $order->order_number . ' - ' . config('app.name', 'Ecommerce'))

@section('content')
{{-- Breadcrumb + Header --}}
<section class="bg-gradient-to-r from-slate-50 via-white to-emerald-50/30 border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <nav class="flex items-center gap-2 text-sm text-slate-400 mb-2">
            <a href="{{ route('home') }}" class="hover:text-emerald-600 transition-colors">Home</a>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ route('orders.index') }}" class="hover:text-emerald-600 transition-colors">My Orders</a>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-slate-700 font-medium">{{ $order->order_number }}</span>
        </nav>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-slate-900">{{ $order->order_number }}</h1>
                <p class="text-sm text-slate-500 mt-1">Placed on {{ $order->created_at->format('F d, Y \a\t g:i A') }}</p>
            </div>
            <a href="{{ route('orders.index') }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-slate-600 bg-slate-50 hover:bg-slate-100 rounded-xl transition-all duration-200 w-fit">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to Orders
            </a>
        </div>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">
        {{-- Left: Order Items --}}
        <div class="lg:col-span-3">
            <div class="glass-card rounded-2xl overflow-hidden shadow-soft border-slate-200/50">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                    <h5 class="font-semibold text-slate-900">Items</h5>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-slate-50/50 border-b border-slate-100">
                                <th class="text-left py-3 px-4 font-semibold text-slate-600">Product</th>
                                <th class="text-left py-3 px-4 font-semibold text-slate-600">Price</th>
                                <th class="text-left py-3 px-4 font-semibold text-slate-600">Qty</th>
                                <th class="text-right py-3 px-4 font-semibold text-slate-600">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($order->items as $item)
                            <tr>
                                <td class="py-3 px-4">
                                    <div class="flex items-center gap-3">
                                        @if($item->product->image)
                                            <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-12 h-12 rounded-xl object-cover">
                                        @else
                                            <div class="w-12 h-12 rounded-xl bg-slate-100 flex items-center justify-center">
                                                <svg class="w-5 h-5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                            </div>
                                        @endif
                                        <span class="font-medium text-slate-800">{{ $item->product->name }}</span>
                                    </div>
                                </td>
                                <td class="py-3 px-4 text-slate-600">${{ number_format($item->price, 2) }}</td>
                                <td class="py-3 px-4 text-slate-600">{{ $item->quantity }}</td>
                                <td class="py-3 px-4 text-right font-semibold text-slate-800">${{ number_format($item->quantity * $item->price, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Right: Order Info + Status --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Order Status Timeline --}}
            <div class="glass-card rounded-2xl p-6 shadow-soft border-slate-200/50">
                @php
                    $statusBadgeColors = [
                        'pending' => 'text-yellow-700 bg-yellow-50 border-yellow-200',
                        'processing' => 'text-blue-700 bg-blue-50 border-blue-200',
                        'shipped' => 'text-indigo-700 bg-indigo-50 border-indigo-200',
                        'delivered' => 'text-emerald-700 bg-emerald-50 border-emerald-200',
                        'cancelled' => 'text-red-700 bg-red-50 border-red-200',
                    ];
                    $badgeColor = $statusBadgeColors[$order->status] ?? 'text-slate-700 bg-slate-50 border-slate-200';
                    $steps = ['pending', 'processing', 'shipped', 'delivered'];
                    $currentIndex = array_search($order->status, $steps);
                @endphp

                <div class="text-center mb-5">
                    <span class="inline-flex items-center px-3 py-1 rounded-lg text-sm font-semibold border {{ $badgeColor }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>

                @if($order->status !== 'cancelled')
                <div class="space-y-0">
                    @foreach($steps as $index => $step)
                    <div class="flex items-start gap-3 pb-6 relative">
                        <div class="flex flex-col items-center">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center shrink-0 {{ $index <= $currentIndex ? 'bg-emerald-500' : 'bg-slate-200' }}">
                                @if($index < $currentIndex)
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                    </svg>
                                @elseif($index === $currentIndex)
                                    <div class="w-3 h-3 bg-white rounded-full"></div>
                                @else
                                    <div class="w-3 h-3 bg-white rounded-full"></div>
                                @endif
                            </div>
                            @if(!$loop->last)
                                <div class="w-0.5 h-full {{ $index < $currentIndex ? 'bg-emerald-500' : 'bg-slate-200' }} mt-1"></div>
                            @endif
                        </div>
                        <div class="pt-1.5">
                            <span class="text-sm {{ $index <= $currentIndex ? 'font-semibold text-slate-800' : 'text-slate-400' }}">
                                {{ ucfirst($step) }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            {{-- Summary --}}
            <div class="glass-card rounded-2xl p-6 shadow-soft border-slate-200/50">
                <h5 class="font-semibold text-slate-900 mb-4">Summary</h5>
                <div class="space-y-3">
                    <div>
                        <span class="text-xs text-slate-400 block">Payment Method</span>
                        <span class="text-sm font-semibold text-slate-800 capitalize">{{ $order->payment_method }}</span>
                    </div>
                    <div>
                        <span class="text-xs text-slate-400 block">Payment Status</span>
                        <span class="text-sm font-semibold text-slate-800 capitalize">{{ $order->payment_status }}</span>
                    </div>
                    <div>
                        <span class="text-xs text-slate-400 block">Shipping Address</span>
                        <p class="text-sm text-slate-700 mt-0.5">{{ $order->shipping_address }}</p>
                    </div>
                </div>
                <div class="border-t border-slate-100 pt-4 mt-4">
                    <div class="flex justify-between items-center">
                        <span class="font-bold text-slate-900">Total</span>
                        <span class="font-bold text-xl text-slate-900">${{ number_format($order->total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
