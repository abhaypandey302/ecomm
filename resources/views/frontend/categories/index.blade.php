@extends('layouts.app')

@section('title', 'Categories - ' . config('app.name', 'Ecommerce'))

@php
$catStyles = [
    ['emoji' => '🖥️', 'grad' => 'from-emerald-500 via-emerald-400 to-teal-500', 'light' => 'from-emerald-50 to-teal-50', 'shadow' => 'shadow-emerald-500/25'],
    ['emoji' => '👗', 'grad' => 'from-pink-500 via-rose-400 to-fuchsia-500', 'light' => 'from-pink-50 to-rose-50', 'shadow' => 'shadow-pink-500/25'],
    ['emoji' => '🏠', 'grad' => 'from-amber-500 via-yellow-400 to-orange-500', 'light' => 'from-amber-50 to-yellow-50', 'shadow' => 'shadow-amber-500/25'],
    ['emoji' => '⚽', 'grad' => 'from-blue-500 via-sky-400 to-cyan-500', 'light' => 'from-blue-50 to-sky-50', 'shadow' => 'shadow-blue-500/25'],
    ['emoji' => '📚', 'grad' => 'from-violet-500 via-purple-400 to-indigo-500', 'light' => 'from-violet-50 to-purple-50', 'shadow' => 'shadow-violet-500/25'],
    ['emoji' => '🎵', 'grad' => 'from-rose-500 via-pink-400 to-red-500', 'light' => 'from-rose-50 to-pink-50', 'shadow' => 'shadow-rose-500/25'],
    ['emoji' => '⌚', 'grad' => 'from-slate-700 via-slate-600 to-zinc-500', 'light' => 'from-slate-100 to-zinc-100', 'shadow' => 'shadow-slate-700/25'],
    ['emoji' => '🎮', 'grad' => 'from-cyan-500 via-teal-400 to-emerald-500', 'light' => 'from-cyan-50 to-teal-50', 'shadow' => 'shadow-cyan-500/25'],
    ['emoji' => '💄', 'grad' => 'from-fuchsia-500 via-pink-400 to-rose-500', 'light' => 'from-fuchsia-50 to-pink-50', 'shadow' => 'shadow-fuchsia-500/25'],
    ['emoji' => '🔧', 'grad' => 'from-orange-500 via-amber-400 to-yellow-500', 'light' => 'from-orange-50 to-amber-50', 'shadow' => 'shadow-orange-500/25'],
    ['emoji' => '🌿', 'grad' => 'from-emerald-600 via-green-500 to-lime-500', 'light' => 'from-green-50 to-lime-50', 'shadow' => 'shadow-green-500/25'],
    ['emoji' => '🧸', 'grad' => 'from-sky-500 via-blue-400 to-indigo-500', 'light' => 'from-sky-50 to-blue-50', 'shadow' => 'shadow-sky-500/25'],
];
@endphp

@section('content')
<section class="bg-gradient-to-r from-slate-50 via-white to-emerald-50/30 border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <nav class="flex items-center gap-2 text-sm text-slate-400 mb-2">
            <a href="{{ route('home') }}" class="hover:text-emerald-600 transition-colors">Home</a>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-slate-700 font-medium">Categories</span>
        </nav>
        <h1 class="text-2xl md:text-3xl font-bold text-slate-900">All Categories</h1>
        <p class="text-sm text-slate-500 mt-1">Browse products by category</p>
    </div>
</section>

<section class="py-12 md:py-16 bg-gradient-to-b from-white to-emerald-50/20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($categories->isEmpty())
            <div class="glass-card rounded-2xl p-12 text-center border-slate-200/50">
                <svg class="w-16 h-16 mx-auto text-slate-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
                <h5 class="text-lg font-semibold text-slate-700 mb-2">No categories yet</h5>
                <p class="text-sm text-slate-400">Check back soon for new categories!</p>
            </div>
        @else
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
                @foreach($categories as $cat)
                @php $s = $catStyles[$loop->index % count($catStyles)]; @endphp
                <a href="{{ route('products.index', ['category' => $cat->id]) }}" class="group">
                    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br {{ $s['light'] }} p-6 md:p-8 transition-all duration-500 ease-out hover:scale-[1.03] hover:shadow-xl {{ $s['shadow'] }}">
                        <div class="absolute -top-10 -right-10 w-32 h-32 rounded-full bg-gradient-to-br {{ $s['grad'] }} opacity-10 group-hover:opacity-20 group-hover:scale-125 transition-all duration-500"></div>
                        <div class="absolute -bottom-8 -left-8 w-24 h-24 rounded-full bg-gradient-to-br {{ $s['grad'] }} opacity-5"></div>

                        <div class="relative flex flex-col items-center text-center">
                            <div class="w-16 h-16 md:w-20 md:h-20 rounded-2xl bg-gradient-to-br {{ $s['grad'] }} flex items-center justify-center text-3xl md:text-4xl shadow-lg group-hover:scale-110 group-hover:shadow-xl transition-all duration-300">
                                {{ $s['emoji'] }}
                            </div>
                            <h3 class="text-sm md:text-lg font-bold text-slate-800 mt-4 group-hover:text-slate-900">{{ $cat->name }}</h3>
                            <p class="text-xs md:text-sm text-slate-400 mt-1 font-medium">{{ $cat->active_products_count }} product{{ $cat->active_products_count !== 1 ? 's' : '' }}</p>
                        </div>

                        <div class="absolute inset-0 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none">
                            <div class="absolute inset-0 rounded-2xl bg-gradient-to-br {{ $s['grad'] }} opacity-[0.04]"></div>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
