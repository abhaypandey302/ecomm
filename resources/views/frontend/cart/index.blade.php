@extends('layouts.app')

@section('title', 'Shopping Cart - ' . config('app.name', 'Ecommerce'))

@section('content')
<section class="bg-gradient-to-r from-slate-50 via-white to-emerald-50/30 border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <nav class="flex items-center gap-2 text-sm text-slate-400 mb-2">
            <a href="{{ route('home') }}" class="hover:text-emerald-600 transition-colors">Home</a>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ route('products.index') }}" class="hover:text-emerald-600 transition-colors">Products</a>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-slate-700 font-medium">Cart</span>
        </nav>
        <h1 class="text-2xl md:text-3xl font-bold text-slate-900">Shopping Cart</h1>
        <p class="text-sm text-slate-500 mt-1">{{ $cartItems->count() }} item(s) in your cart</p>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    @if($cartItems->isEmpty())
        <div class="glass-card rounded-2xl p-12 shadow-soft border-slate-200/50 text-center">
            <svg class="w-16 h-16 mx-auto text-slate-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/>
            </svg>
            <h5 class="text-lg font-semibold text-slate-700 mb-2">Your cart is empty</h5>
            <p class="text-sm text-slate-400 mb-6">Looks like you haven't added anything yet.</p>
            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 px-6 py-2.5 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 text-white text-sm font-semibold rounded-xl transition-all duration-200 btn-premium shadow-glow">
                Start Shopping
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Cart Items --}}
            <div class="lg:col-span-2 space-y-3">
                @foreach($cartItems as $item)
                <div class="glass-card rounded-2xl p-4 md:p-5 shadow-soft border-slate-200/50">
                    <div class="flex items-center gap-4">
                        {{-- Product Image --}}
                        <a href="{{ route('products.show', $item->product->slug) }}" class="shrink-0">
                            @if($item->product->image)
                                <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-16 h-16 md:w-20 md:h-20 rounded-xl object-cover">
                            @else
                                <div class="w-16 h-16 md:w-20 md:h-20 rounded-xl bg-slate-100 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            @endif
                        </a>

                        {{-- Details --}}
                        <div class="flex-1 min-w-0">
                            <a href="{{ route('products.show', $item->product->slug) }}" class="text-sm md:text-base font-semibold text-slate-800 hover:text-emerald-600 transition-colors line-clamp-1">{{ $item->product->name }}</a>
                            <p class="text-xs text-slate-400 mt-0.5">{{ $item->product->category->name ?? '' }}</p>
                            <p class="text-sm font-bold text-slate-900 mt-1 md:hidden">${{ number_format($item->product->price, 2) }}</p>

                            {{-- Quantity + Subtotal (mobile) --}}
                            <div class="flex items-center justify-between mt-2 md:hidden">
                                <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex items-center gap-1">
                                    @csrf
                                    @method('PUT')
                                    <div class="flex items-center border border-slate-200 rounded-xl overflow-hidden">
                                        <button type="button" class="qty-minus w-8 h-8 flex items-center justify-center text-slate-500 hover:bg-slate-50 hover:text-emerald-600 transition-colors text-sm cursor-pointer" data-id="{{ $item->id }}">−</button>
                                        <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}"
                                            class="qty-input w-10 h-8 text-center text-xs font-semibold text-slate-800 border-x border-slate-200 outline-none bg-transparent" readonly>
                                        <button type="button" class="qty-plus w-8 h-8 flex items-center justify-center text-slate-500 hover:bg-slate-50 hover:text-emerald-600 transition-colors text-sm cursor-pointer" data-id="{{ $item->id }}">+</button>
                                    </div>
                                    <button type="submit" class="hidden update-submit">Update</button>
                                </form>
                                <span class="text-sm font-bold text-slate-800">${{ number_format($item->quantity * $item->product->price, 2) }}</span>
                            </div>
                        </div>

                        {{-- Desktop: Price --}}
                        <div class="hidden md:block text-sm font-semibold text-slate-700 w-20 text-right">${{ number_format($item->product->price, 2) }}</div>

                        {{-- Desktop: Quantity --}}
                        <div class="hidden md:block">
                            <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex items-center gap-1">
                                @csrf
                                @method('PUT')
                                <div class="flex items-center border border-slate-200 rounded-xl overflow-hidden">
                                    <button type="button" class="qty-minus w-9 h-9 flex items-center justify-center text-slate-500 hover:bg-slate-50 hover:text-emerald-600 transition-colors cursor-pointer" data-id="{{ $item->id }}">−</button>
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}"
                                        class="qty-input w-12 h-9 text-center text-sm font-semibold text-slate-800 border-x border-slate-200 outline-none bg-transparent" readonly>
                                    <button type="button" class="qty-plus w-9 h-9 flex items-center justify-center text-slate-500 hover:bg-slate-50 hover:text-emerald-600 transition-colors cursor-pointer" data-id="{{ $item->id }}">+</button>
                                </div>
                                <button type="submit" class="hidden update-submit">Update</button>
                            </form>
                            <p class="text-[11px] text-slate-400 mt-1 text-center">{{ $item->product->stock }} available</p>
                        </div>

                        {{-- Desktop: Subtotal --}}
                        <div class="hidden md:block text-sm font-bold text-slate-800 w-24 text-right">${{ number_format($item->quantity * $item->product->price, 2) }}</div>

                        {{-- Remove --}}
                        <form action="{{ route('cart.destroy', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1.5 text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-all cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Order Summary --}}
            <div class="lg:col-span-1">
                <div class="glass-card rounded-2xl p-6 shadow-soft border-slate-200/50 sticky top-24">
                    <h5 class="font-bold text-slate-900 mb-5">Order Summary</h5>

                    <div class="space-y-3 mb-4">
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-500">Subtotal ({{ $cartItems->count() }} items)</span>
                            <span class="font-medium text-slate-700">${{ number_format($totals['subtotal'], 2) }}</span>
                        </div>
                        @if($totals['discount'] > 0)
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-500">Discount</span>
                            <span class="font-medium text-rose-500">
                                @if($totals['coupon'])
                                    -${{ number_format($totals['discount'], 2) }}
                                    <span class="text-xs text-slate-400 font-normal">({{ $totals['coupon']->code }})</span>
                                @else
                                    -${{ number_format($totals['discount'], 2) }}
                                @endif
                            </span>
                        </div>
                        @endif
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-500">Shipping</span>
                            <span class="font-medium text-emerald-600">Free</span>
                        </div>
                    </div>

                    <div class="border-t border-slate-100 pt-4 mb-6">
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-slate-900">Total</span>
                            <span class="font-bold text-xl text-slate-900">${{ number_format($totals['total'], 2) }}</span>
                        </div>
                    </div>

                    <a href="{{ route('checkout.index') }}" class="flex items-center justify-center gap-2 w-full py-2.5 px-4 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 text-white text-sm font-semibold rounded-xl transition-all duration-200 btn-premium shadow-glow mb-3">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        Proceed to Checkout
                    </a>

                    <a href="{{ route('products.index') }}" class="flex items-center justify-center gap-2 w-full py-2.5 px-4 text-sm font-medium text-slate-600 bg-slate-50 hover:bg-slate-100 rounded-xl transition-all duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>

<script>
    document.querySelectorAll('.qty-minus, .qty-plus').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var container = this.closest('.flex.items-center');
            var input = container.querySelector('.qty-input');
            var current = parseInt(input.value);
            var max = parseInt(input.getAttribute('max'));
            if (this.classList.contains('qty-minus') && current > 1) {
                input.value = current - 1;
            } else if (this.classList.contains('qty-plus') && current < max) {
                input.value = current + 1;
            }
            container.querySelector('.update-submit').click();
        });
    });
</script>
@endsection
