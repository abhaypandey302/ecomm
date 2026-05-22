@extends('layouts.app')

@section('title', 'Checkout - ' . config('app.name', 'Ecommerce'))

@section('content')
<section class="bg-gradient-to-r from-slate-50 via-white to-emerald-50/30 border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <nav class="flex items-center gap-2 text-sm text-slate-400 mb-2">
            <a href="{{ route('home') }}" class="hover:text-emerald-600 transition-colors">Home</a>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ route('cart.index') }}" class="hover:text-emerald-600 transition-colors">Cart</a>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-slate-700 font-medium">Checkout</span>
        </nav>
        <h1 class="text-2xl md:text-3xl font-bold text-slate-900">Checkout</h1>
    </div>
</section>

{{-- Step Indicator --}}
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
    <div class="flex items-center justify-center gap-0 max-w-md mx-auto">
        <div class="flex items-center">
            <div class="w-8 h-8 rounded-full bg-emerald-500 flex items-center justify-center">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            </div>
            <span class="text-xs font-semibold text-emerald-600 ml-2">Cart</span>
        </div>
        <div class="w-12 md:w-20 h-0.5 mx-2 bg-emerald-500"></div>
        <div class="flex items-center">
            <div class="w-8 h-8 rounded-full bg-emerald-500 flex items-center justify-center">
                <span class="text-xs font-bold text-white">2</span>
            </div>
            <span class="text-xs font-semibold text-emerald-600 ml-2">Checkout</span>
        </div>
        <div class="w-12 md:w-20 h-0.5 mx-2 bg-slate-200"></div>
        <div class="flex items-center">
            <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center">
                <span class="text-xs font-bold text-slate-400">3</span>
            </div>
            <span class="text-xs font-semibold text-slate-400 ml-2">Payment</span>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <form method="POST" action="{{ route('checkout.store') }}">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">
            {{-- Left Column: Shipping + Payment --}}
            <div class="lg:col-span-3 space-y-6">

                {{-- Shipping Address --}}
                <div class="glass-card rounded-2xl overflow-hidden shadow-soft border-slate-200/50">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <h5 class="font-semibold text-slate-900">Shipping Address</h5>
                        </div>
                    </div>
                    <div class="p-6">
                        <div>
                            <label for="shipping_address" class="block text-sm font-medium text-slate-700 mb-1.5">Full Address <span class="text-red-400">*</span></label>
                            <textarea name="shipping_address" id="shipping_address" rows="3" required
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white/50 text-sm text-slate-900 placeholder-slate-400 outline-none transition-all duration-200 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20 @error('shipping_address') border-red-300 focus:border-red-400 focus:ring-red-400/20 @enderror"
                                placeholder="Street, city, state, ZIP code">{{ old('shipping_address') }}</textarea>
                            @error('shipping_address')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Payment Method --}}
                <div class="glass-card rounded-2xl overflow-hidden shadow-soft border-slate-200/50">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                            </svg>
                            <h5 class="font-semibold text-slate-900">Payment Method</h5>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            <label class="flex flex-col items-center gap-2 p-4 rounded-xl border border-slate-200 hover:border-emerald-300 cursor-pointer transition-all has-checked:border-emerald-500 has-checked:bg-emerald-50/50">
                                <input type="radio" name="payment_method" value="cod" class="sr-only peer" {{ old('payment_method', 'cod') === 'cod' ? 'checked' : '' }}>
                                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                                </div>
                                <div class="text-center">
                                    <p class="text-sm font-semibold text-slate-800 peer-checked:text-emerald-600">Cash on Delivery</p>
                                    <p class="text-xs text-slate-400">Pay when delivered</p>
                                </div>
                            </label>
                            <label class="flex flex-col items-center gap-2 p-4 rounded-xl border border-slate-200 hover:border-emerald-300 cursor-pointer transition-all has-checked:border-emerald-500 has-checked:bg-emerald-50/50">
                                <input type="radio" name="payment_method" value="stripe" class="sr-only peer" {{ old('payment_method') === 'stripe' ? 'checked' : '' }}>
                                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                </div>
                                <div class="text-center">
                                    <p class="text-sm font-semibold text-slate-800 peer-checked:text-emerald-600">Card (Stripe)</p>
                                    <p class="text-xs text-slate-400">Secure payment</p>
                                </div>
                            </label>
                            <label class="flex flex-col items-center gap-2 p-4 rounded-xl border border-slate-200 hover:border-emerald-300 cursor-pointer transition-all has-checked:border-emerald-500 has-checked:bg-emerald-50/50">
                                <input type="radio" name="payment_method" value="paypal" class="sr-only peer" {{ old('payment_method') === 'paypal' ? 'checked' : '' }}>
                                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-400 to-indigo-600 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                                </div>
                                <div class="text-center">
                                    <p class="text-sm font-semibold text-slate-800 peer-checked:text-emerald-600">PayPal</p>
                                    <p class="text-xs text-slate-400">Fast & secure</p>
                                </div>
                            </label>
                        </div>
                        @error('payment_method')
                            <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Right Column: Order Summary --}}
            <div class="lg:col-span-2">
                <div class="glass-card rounded-2xl overflow-hidden shadow-soft border-slate-200/50 sticky top-24">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            <h5 class="font-semibold text-slate-900">Order Summary</h5>
                        </div>
                    </div>
                    <div class="p-6">
                        {{-- Coupon Code --}}
                        <div class="mb-5 pb-5 border-b border-slate-100">
                            <label for="coupon_code" class="block text-xs font-medium text-slate-500 mb-1.5">Coupon Code</label>
                            <div class="flex gap-2">
                                <input type="text" name="coupon_code" id="coupon_code" value="{{ old('coupon_code') }}"
                                    class="flex-1 px-3 py-2 rounded-xl border border-slate-200 bg-white/50 text-sm text-slate-900 placeholder-slate-400 outline-none transition-all duration-200 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20 @error('coupon_code') border-red-300 focus:border-red-400 focus:ring-red-400/20 @enderror"
                                    placeholder="Enter coupon code">
                            </div>
                            @error('coupon_code')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-4 mb-5">
                            @foreach($cartItems as $item)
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
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-slate-800 truncate">{{ $item->product->name }}</p>
                                    <p class="text-xs text-slate-400">{{ $item->quantity }} x ${{ number_format($item->product->price, 2) }}</p>
                                </div>
                                <span class="text-sm font-semibold text-slate-800">${{ number_format($item->quantity * $item->product->price, 2) }}</span>
                            </div>
                            @endforeach
                        </div>

                        <div class="border-t border-slate-100 pt-4 space-y-2">
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500">Subtotal</span>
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

                        <div class="border-t border-slate-100 pt-4 mt-4 mb-6">
                            <div class="flex justify-between items-center">
                                <span class="font-bold text-slate-900">Total</span>
                                <span class="font-bold text-xl text-slate-900">${{ number_format($totals['total'], 2) }}</span>
                            </div>
                        </div>

                        <button type="submit" class="flex items-center justify-center gap-2 w-full py-3 px-4 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 text-white text-sm font-semibold rounded-xl transition-all duration-200 btn-premium shadow-glow mb-3 cursor-pointer active:scale-[0.98]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Place Order
                        </button>

                        <a href="{{ route('cart.index') }}" class="flex items-center justify-center gap-2 w-full py-2.5 px-4 text-sm font-medium text-slate-600 bg-slate-50 hover:bg-slate-100 rounded-xl transition-all duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                            Back to Cart
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
