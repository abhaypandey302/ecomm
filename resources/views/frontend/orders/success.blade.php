@extends('layouts.app')

@section('title', 'Order Placed! - ' . config('app.name', 'Ecommerce'))

@push('styles')
<style>
    .success-checkmark {
        width: 80px;
        height: 80px;
        margin: 0 auto;
    }
    .success-checkmark .check-icon {
        width: 80px;
        height: 80px;
        position: relative;
        border-radius: 50%;
        box-sizing: content-box;
        border: 4px solid #10b981;
    }
    .success-checkmark .check-icon::before {
        top: 50%;
        left: 50%;
        height: 100%;
        width: 100%;
        border-radius: 50%;
        content: '';
        position: absolute;
    }
    .success-checkmark .check-icon .icon-line {
        height: 5px;
        background-color: #10b981;
        display: block;
        border-radius: 2px;
        position: absolute;
        z-index: 10;
    }
    .success-checkmark .check-icon .icon-line.line-tip {
        top: 46px;
        left: 14px;
        width: 25px;
        transform: rotate(45deg);
        animation: icon-line-tip 0.75s;
    }
    .success-checkmark .check-icon .icon-line.line-long {
        top: 38px;
        right: 8px;
        width: 47px;
        transform: rotate(-45deg);
        animation: icon-line-long 0.75s;
    }
    .success-checkmark .check-icon .icon-circle {
        top: -4px;
        left: -4px;
        z-index: 10;
        width: 80px;
        height: 80px;
        border-radius: 50%;
        position: absolute;
        box-sizing: content-box;
        border: 4px solid #10b981;
    }
    .success-checkmark .check-icon .icon-fix {
        top: 50%;
        left: 50%;
        width: 5px;
        height: 85px;
        background-color: #fff;
        position: absolute;
        z-index: 1;
    }
    @keyframes icon-line-tip {
        0% { width: 0; left: 1px; top: 19px; }
        54% { width: 0; left: 1px; top: 19px; }
        70% { width: 50px; left: -8px; top: 37px; }
        84% { width: 17px; left: 21px; top: 48px; }
        100% { width: 25px; left: 14px; top: 46px; }
    }
    @keyframes icon-line-long {
        0% { width: 0; right: 46px; top: 54px; }
        65% { width: 0; right: 46px; top: 54px; }
        84% { width: 55px; right: 0px; top: 35px; }
        100% { width: 47px; right: 8px; top: 38px; }
    }
</style>
@endpush

@section('content')
<section class="bg-gradient-to-r from-slate-50 via-white to-emerald-50/30 border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <nav class="flex items-center gap-2 text-sm text-slate-400 mb-2">
            <a href="{{ route('home') }}" class="hover:text-emerald-600 transition-colors">Home</a>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ route('orders.index') }}" class="hover:text-emerald-600 transition-colors">Orders</a>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-slate-700 font-medium">Success</span>
        </nav>
    </div>
</section>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-20 text-center">
    <div class="success-checkmark mb-6">
        <div class="check-icon">
            <span class="icon-line line-tip"></span>
            <span class="icon-line line-long"></span>
            <div class="icon-circle"></div>
            <div class="icon-fix"></div>
        </div>
    </div>

    <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900 mb-3">Order Placed! 🎉</h1>
    <p class="text-slate-500 mb-2">Thank you for your purchase!</p>
    <p class="text-sm text-slate-400 mb-8">Your order number is <strong class="text-emerald-600">{{ $order->order_number }}</strong></p>

    <div class="glass-card rounded-2xl p-6 md:p-8 border-slate-200/50 shadow-soft text-left mb-8">
        <div class="grid grid-cols-2 gap-6 mb-6">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">Order Date</p>
                <p class="text-sm font-semibold text-slate-800">{{ $order->created_at->format('M d, Y') }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">Payment Method</p>
                <p class="text-sm font-semibold text-slate-800 capitalize">{{ $order->payment_method }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">Status</p>
                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold border text-yellow-700 bg-yellow-50 border-yellow-200 capitalize">{{ $order->status }}</span>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">Total Charged</p>
                <p class="text-lg font-extrabold text-emerald-600">${{ number_format($order->total, 2) }}</p>
            </div>
        </div>

        <div class="border-t border-slate-100 pt-4">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">Shipping Address</p>
            <p class="text-sm text-slate-600">{{ $order->shipping_address }}</p>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
        <a href="{{ route('orders.show', $order) }}" class="inline-flex items-center gap-2 px-8 py-3 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 text-white font-semibold rounded-2xl transition-all duration-200 btn-premium shadow-glow">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            View Order Details
        </a>
        <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 px-8 py-3 text-sm font-semibold text-slate-600 bg-slate-50 hover:bg-slate-100 rounded-2xl transition-all duration-200 border border-slate-200">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Continue Shopping
        </a>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var count = 200;
        var defaults = { origin: { y: 0.7 } };
        function fire(particleRatio, opts) {
            confetti(Object.assign({}, defaults, opts, { particleCount: Math.floor(count * particleRatio) }));
        }
        fire(0.25, { spread: 26, startVelocity: 55 });
        fire(0.2, { spread: 60 });
        fire(0.35, { spread: 100, decay: 0.91, scalar: 0.8 });
        fire(0.1, { spread: 120, startVelocity: 25, decay: 0.92, scalar: 1.2 });
        fire(0.1, { spread: 120, startVelocity: 45 });
    });
</script>
@endpush
