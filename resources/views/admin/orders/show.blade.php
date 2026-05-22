@extends('layouts.admin')

@section('title', 'Order ' . $order->order_number . ' - Admin')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 mb-6">
    <div>
        <h3 class="text-lg font-bold text-slate-900">Order {{ $order->order_number }}</h3>
        <p class="text-sm text-slate-500 mt-0.5">Placed on {{ $order->created_at->format('F d, Y \a\t g:i A') }}</p>
    </div>
    <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 rounded-xl transition-all duration-200">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Back to Orders
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
    <div class="lg:col-span-3 space-y-6">
        {{-- Items --}}
        <div class="glass-card rounded-2xl overflow-hidden shadow-soft border-slate-200/50">
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    <h5 class="font-semibold text-slate-900">Items</h5>
                </div>
                <span class="text-xs font-medium text-slate-500 bg-slate-100 px-2 py-0.5 rounded-lg">{{ $order->items->count() }} item(s)</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100">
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
                                        <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-10 h-10 rounded-lg object-cover shrink-0">
                                    @else
                                        <div class="w-10 h-10 rounded-lg bg-slate-100 flex items-center justify-center shrink-0">
                                            <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-medium text-slate-800">{{ $item->product->name }}</p>
                                        <p class="text-xs text-slate-400">{{ $item->product->category->name ?? '' }}</p>
                                    </div>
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

        {{-- Customer Info --}}
        <div class="glass-card rounded-2xl p-6 shadow-soft border-slate-200/50">
            <div class="flex items-center gap-2.5 mb-4">
                <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                <h5 class="font-semibold text-slate-900">Customer</h5>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div class="space-y-2">
                    <div class="flex items-center gap-2">
                        <span class="text-slate-400">Name:</span>
                        <span class="font-medium text-slate-800">{{ $order->user->name }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-slate-400">Email:</span>
                        <span class="font-medium text-slate-800">{{ $order->user->email }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-slate-400">Role:</span>
                        <span class="inline-flex px-2 py-0.5 rounded-lg text-xs font-semibold {{ $order->user->isAdmin() ? 'text-rose-700 bg-rose-50 border border-rose-200' : 'text-slate-500 bg-slate-100' }}">{{ ucfirst($order->user->role) }}</span>
                    </div>
                </div>
                <div>
                    <span class="text-slate-400 block mb-1">Shipping Address:</span>
                    <p class="text-slate-700 leading-relaxed bg-slate-50 rounded-xl p-3 border border-slate-100">{{ $order->shipping_address }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Right: Status + Summary --}}
    <div class="lg:col-span-2 space-y-6">
        {{-- Timeline --}}
        <div class="glass-card rounded-2xl p-6 shadow-soft border-slate-200/50">
            @php
                $sc = ['pending' => 'text-yellow-700 bg-yellow-50 border-yellow-200', 'processing' => 'text-blue-700 bg-blue-50 border-blue-200', 'shipped' => 'text-indigo-700 bg-indigo-50 border-indigo-200', 'delivered' => 'text-emerald-700 bg-emerald-50 border-emerald-200', 'cancelled' => 'text-red-700 bg-red-50 border-red-200'];
                $badgeColor = $sc[$order->status] ?? 'text-slate-700 bg-slate-50 border-slate-200';
                $steps = ['pending', 'processing', 'shipped', 'delivered'];
                $currentIndex = $order->status === 'cancelled' ? -1 : array_search($order->status, $steps);
            @endphp
            <div class="flex items-center gap-2.5 mb-5">
                <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                <h5 class="font-semibold text-slate-900">Order Timeline</h5>
            </div>
            <div class="text-center mb-4">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-semibold border {{ $badgeColor }}">
                    <span class="w-2 h-2 rounded-full {{ $order->status === 'pending' ? 'bg-yellow-400 animate-pulse' : ($order->status === 'delivered' ? 'bg-emerald-500' : ($order->status === 'cancelled' ? 'bg-red-500' : 'bg-blue-400')) }}"></span>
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
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            @elseif($index === $currentIndex)
                                <div class="w-3 h-3 bg-white rounded-full animate-pulse"></div>
                            @else
                                <div class="w-3 h-3 bg-white rounded-full"></div>
                            @endif
                        </div>
                        @if(!$loop->last)
                            <div class="w-0.5 h-full {{ $index < $currentIndex ? 'bg-emerald-500' : 'bg-slate-200' }} mt-1"></div>
                        @endif
                    </div>
                    <div class="pt-1.5">
                        <span class="text-sm {{ $index <= $currentIndex ? 'font-semibold text-slate-800' : 'text-slate-400' }}">{{ ucfirst($step) }}</span>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-4">
                <span class="text-sm font-medium text-red-500">This order has been cancelled.</span>
            </div>
            @endif

            @if($order->statuses->count())
            <div class="mt-6 pt-5 border-t border-slate-100">
                <h6 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-3">Status History</h6>
                <div class="space-y-3">
                    @foreach($order->statuses->sortByDesc('created_at') as $statusLog)
                    <div class="flex items-start gap-3 text-sm">
                        <div class="w-2 h-2 rounded-full mt-1.5 shrink-0 {{ $sc[$statusLog->status] ? 'bg-current' : 'bg-slate-300' }} {{ $statusLog->status === 'pending' ? 'text-yellow-400' : ($statusLog->status === 'delivered' ? 'text-emerald-500' : ($statusLog->status === 'cancelled' ? 'text-red-500' : ($statusLog->status === 'shipped' ? 'text-indigo-400' : 'text-blue-400'))) }}"></div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-medium text-slate-800">{{ ucfirst($statusLog->status) }}</span>
                                <span class="text-xs text-slate-400 whitespace-nowrap">{{ $statusLog->created_at->format('M d, g:i A') }}</span>
                            </div>
                            @if($statusLog->notes)
                            <p class="text-xs text-slate-500 mt-0.5">{{ $statusLog->notes }}</p>
                            @endif
                            @if($statusLog->changedBy)
                            <p class="text-xs text-slate-400 mt-0.5">by {{ $statusLog->changedBy->name }}</p>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        {{-- Update Status --}}
        <div class="glass-card rounded-2xl p-6 shadow-soft border-slate-200/50">
            <div class="flex items-center gap-2.5 mb-4">
                <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                <h5 class="font-semibold text-slate-900">Update Status</h5>
            </div>
            <form method="POST" action="{{ route('admin.orders.update-status', $order) }}">
                @csrf @method('PATCH')
                <select name="status" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-900 outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20 mb-4">
                    @foreach(['pending', 'processing', 'shipped', 'delivered', 'cancelled'] as $s)
                        <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="w-full py-2.5 px-4 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 text-white text-sm font-semibold rounded-xl transition-all duration-200 btn-premium shadow-glow cursor-pointer">Update Status</button>
            </form>
        </div>

        {{-- Order Summary --}}
        <div class="glass-card rounded-2xl p-6 shadow-soft border-slate-200/50">
            <div class="flex items-center gap-2.5 mb-4">
                <svg class="w-4 h-4 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <h5 class="font-semibold text-slate-900">Order Summary</h5>
            </div>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between items-center py-2 border-b border-slate-50">
                    <span class="text-slate-400">Payment Method</span>
                    <span class="font-medium text-slate-800 capitalize">{{ $order->payment_method }}</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-slate-50">
                    <span class="text-slate-400">Payment Status</span>
                    <span class="font-medium text-slate-800 capitalize">{{ $order->payment_status }}</span>
                </div>
                @if($order->subtotal)
                <div class="flex justify-between items-center py-2 border-b border-slate-50">
                    <span class="text-slate-400">Subtotal</span>
                    <span class="font-medium text-slate-800">${{ number_format($order->subtotal, 2) }}</span>
                </div>
                @endif
                @if($order->coupon)
                <div class="flex justify-between items-center py-2 border-b border-slate-50">
                    <span class="text-slate-400">Coupon</span>
                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-lg text-xs font-semibold font-mono text-emerald-700 bg-emerald-50 border border-emerald-200">
                        {{ $order->coupon->code }}
                        <span class="text-emerald-500">({{ $order->coupon->type === 'percentage' ? $order->coupon->value . '%' : '$' . number_format($order->coupon->value, 2) }})</span>
                    </span>
                </div>
                @endif
                @if($order->discount && $order->discount > 0)
                <div class="flex justify-between items-center py-2 border-b border-slate-50">
                    <span class="text-slate-400">Discount</span>
                    <span class="font-medium text-rose-500">-${{ number_format($order->discount, 2) }}</span>
                </div>
                @endif
                <div class="flex justify-between items-center py-2">
                    <span class="font-bold text-slate-900">Total</span>
                    <span class="font-bold text-xl text-emerald-600">${{ number_format($order->total, 2) }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
