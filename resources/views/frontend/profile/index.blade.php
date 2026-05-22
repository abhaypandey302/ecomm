@extends('layouts.app')

@section('title', 'My Profile - ' . config('app.name', 'Ecommerce'))

@section('content')
<section class="bg-gradient-to-r from-slate-50 via-white to-emerald-50/30 border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <nav class="flex items-center gap-2 text-sm text-slate-400 mb-2">
            <a href="{{ route('home') }}" class="hover:text-emerald-600 transition-colors">Home</a>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-slate-700 font-medium">My Profile</span>
        </nav>
        <h1 class="text-2xl md:text-3xl font-bold text-slate-900">My Profile</h1>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- Profile Info Card --}}
        <div class="lg:col-span-1">
            <div class="glass-card rounded-2xl p-6 shadow-soft border-slate-200/50 text-center">
                <div class="w-20 h-20 rounded-full bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center mx-auto mb-4 shadow-lg">
                    <span class="text-2xl font-bold text-white">{{ substr($user->name, 0, 1) }}</span>
                </div>
                <h5 class="text-lg font-bold text-slate-900">{{ $user->name }}</h5>
                <p class="text-sm text-slate-400">{{ $user->email }}</p>
                <p class="text-xs text-slate-400 mt-1">Member since {{ $user->created_at->format('M Y') }}</p>
            </div>
        </div>

        {{-- Profile Forms --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Update Name/Email --}}
            <div class="glass-card rounded-2xl overflow-hidden shadow-soft border-slate-200/50">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <h5 class="font-semibold text-slate-900">Profile Information</h5>
                    </div>
                </div>
                <div class="p-6">
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="name" class="block text-sm font-medium text-slate-700 mb-1.5">Name</label>
                                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white/50 text-sm text-slate-900 outline-none transition-all duration-200 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20 @error('name') border-red-300 @enderror">
                                @error('name')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">Email</label>
                                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white/50 text-sm text-slate-900 outline-none transition-all duration-200 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20 @error('email') border-red-300 @enderror">
                                @error('email')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 text-white text-sm font-semibold rounded-xl transition-all duration-200 btn-premium shadow-glow cursor-pointer">
                                Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Change Password --}}
            <div class="glass-card rounded-2xl overflow-hidden shadow-soft border-slate-200/50">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <h5 class="font-semibold text-slate-900">Change Password</h5>
                    </div>
                </div>
                <div class="p-6">
                    <form method="POST" action="{{ route('profile.password') }}">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label for="current_password" class="block text-sm font-medium text-slate-700 mb-1.5">Current Password</label>
                                <input type="password" name="current_password" id="current_password"
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white/50 text-sm text-slate-900 outline-none transition-all duration-200 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20 @error('current_password') border-red-300 @enderror">
                                @error('current_password')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">New Password</label>
                                <input type="password" name="password" id="password"
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white/50 text-sm text-slate-900 outline-none transition-all duration-200 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20 @error('password') border-red-300 @enderror">
                                @error('password')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1.5">Confirm Password</label>
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white/50 text-sm text-slate-900 outline-none transition-all duration-200 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20">
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 text-white text-sm font-semibold rounded-xl transition-all duration-200 btn-premium shadow-glow cursor-pointer">
                                Update Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Recent Orders --}}
            <div class="glass-card rounded-2xl overflow-hidden shadow-soft border-slate-200/50">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        <h5 class="font-semibold text-slate-900">Recent Orders</h5>
                    </div>
                    <a href="{{ route('orders.index') }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700">View All</a>
                </div>
                <div class="p-6">
                    @if($orders->isEmpty())
                        <div class="text-center py-6">
                            <svg class="w-12 h-12 mx-auto text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            <p class="text-sm text-slate-400">No orders yet.</p>
                        </div>
                    @else
                        <div class="space-y-3">
                            @foreach($orders as $order)
                                @php
                                    $statusColors = [
                                        'pending' => 'text-yellow-700 bg-yellow-50 border-yellow-200',
                                        'processing' => 'text-blue-700 bg-blue-50 border-blue-200',
                                        'shipped' => 'text-indigo-700 bg-indigo-50 border-indigo-200',
                                        'delivered' => 'text-emerald-700 bg-emerald-50 border-emerald-200',
                                        'cancelled' => 'text-red-700 bg-red-50 border-red-200',
                                    ];
                                    $sc = $statusColors[$order->status] ?? 'text-slate-700 bg-slate-50 border-slate-200';
                                @endphp
                                <div class="flex items-center justify-between p-4 rounded-xl bg-slate-50 border border-slate-100">
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-semibold text-slate-800 truncate">{{ $order->order_number }}</p>
                                        <p class="text-xs text-slate-400">{{ $order->created_at->format('M d, Y') }} - {{ $order->items->count() }} item(s)</p>
                                    </div>
                                    <div class="flex items-center gap-3 shrink-0 ml-3">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-semibold border {{ $sc }}">{{ ucfirst($order->status) }}</span>
                                        <span class="text-sm font-bold text-slate-900">${{ number_format($order->total, 2) }}</span>
                                        <a href="{{ route('orders.show', $order) }}" class="text-emerald-600 hover:text-emerald-700">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
