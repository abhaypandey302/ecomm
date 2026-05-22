@extends('layouts.admin')

@section('title', 'Edit Coupon - Admin')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h3 class="text-lg font-bold text-slate-900">Edit Coupon</h3>
        <p class="text-sm text-slate-500">Update coupon: {{ $coupon->code }}</p>
    </div>
    <a href="{{ route('admin.coupons.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 rounded-xl transition-all duration-200">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Back to Coupons
    </a>
</div>

<div class="max-w-2xl">
    <div class="glass-card rounded-2xl p-6 md:p-8 shadow-soft border-slate-200/50">
        <form method="POST" action="{{ route('admin.coupons.update', $coupon) }}">
            @csrf @method('PUT')
            <div class="space-y-5">
                <div>
                    <label for="code" class="block text-sm font-medium text-slate-700 mb-1.5">Coupon Code <span class="text-red-400">*</span></label>
                    <input type="text" name="code" id="code" value="{{ old('code', $coupon->code) }}" required
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white/50 text-sm text-slate-900 outline-none transition-all duration-200 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20 @error('code') border-red-300 @enderror font-mono uppercase"
                        placeholder="SUMMER20">
                    @error('code') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="type" class="block text-sm font-medium text-slate-700 mb-1.5">Type <span class="text-red-400">*</span></label>
                        <select name="type" id="type" required
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-900 outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20">
                            <option value="fixed" {{ old('type', $coupon->type) === 'fixed' ? 'selected' : '' }}>Fixed ($)</option>
                            <option value="percentage" {{ old('type', $coupon->type) === 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                        </select>
                    </div>
                    <div>
                        <label for="value" class="block text-sm font-medium text-slate-700 mb-1.5">Value <span class="text-red-400">*</span></label>
                        <input type="number" step="0.01" min="0" name="value" id="value" value="{{ old('value', $coupon->value) }}" required
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white/50 text-sm text-slate-900 outline-none transition-all duration-200 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20 @error('value') border-red-300 @enderror"
                            placeholder="10.00">
                        @error('value') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="min_order_amount" class="block text-sm font-medium text-slate-700 mb-1.5">Min Order Amount</label>
                    <input type="number" step="0.01" min="0" name="min_order_amount" id="min_order_amount" value="{{ old('min_order_amount', $coupon->min_order_amount) }}"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white/50 text-sm text-slate-900 outline-none transition-all duration-200 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20">
                </div>

                <div>
                    <label for="max_uses" class="block text-sm font-medium text-slate-700 mb-1.5">Max Uses</label>
                    <input type="number" min="1" name="max_uses" id="max_uses" value="{{ old('max_uses', $coupon->max_uses) }}"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white/50 text-sm text-slate-900 outline-none transition-all duration-200 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="starts_at" class="block text-sm font-medium text-slate-700 mb-1.5">Start Date</label>
                        <input type="datetime-local" name="starts_at" id="starts_at" value="{{ old('starts_at', $coupon->starts_at?->format('Y-m-d\TH:i')) }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white/50 text-sm text-slate-900 outline-none transition-all duration-200 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20">
                    </div>
                    <div>
                        <label for="expires_at" class="block text-sm font-medium text-slate-700 mb-1.5">Expiry Date</label>
                        <input type="datetime-local" name="expires_at" id="expires_at" value="{{ old('expires_at', $coupon->expires_at?->format('Y-m-d\TH:i')) }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white/50 text-sm text-slate-900 outline-none transition-all duration-200 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20">
                    </div>
                </div>

                <div>
                    <label class="inline-flex items-center gap-2.5 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $coupon->is_active) ? 'checked' : '' }} class="w-4 h-4 rounded border-slate-300 text-emerald-500 focus:ring-emerald-400/20">
                        <span class="text-sm text-slate-600">Active</span>
                    </label>
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 text-white text-sm font-semibold rounded-xl transition-all duration-200 btn-premium shadow-glow cursor-pointer">
                        Update Coupon
                    </button>
                    <a href="{{ route('admin.coupons.index') }}" class="px-6 py-2.5 text-sm font-medium text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 rounded-xl transition-all duration-200">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
