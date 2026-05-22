@extends('layouts.app')

@section('title', config('app.name', 'Ecommerce') . ' - Shop Premium Products')

@push('styles')
<style>
    .reveal { opacity: 0; transform: translateY(30px); transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1); }
    .reveal.visible { opacity: 1; transform: translateY(0); }
</style>
@endpush

@section('content')

{{-- ========== PROMO BANNER ========== --}}
<div class="bg-gradient-to-r from-emerald-600 via-emerald-500 to-yellow-500 text-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 py-2.5 flex items-center justify-center gap-2 text-sm font-medium">
        <svg class="w-4 h-4 shrink-0 animate-pulse" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1011.95-4.95c-.592-.591-.98-.985-1.348-1.467-.363-.476-.724-1.063-1.207-2.03zM12.12 15.12A3 3 0 017 13s.879.5 2.5.5c0-1 .5-4 1.25-4.5.5 1 .786 1.293 1.371 1.879A2.99 2.99 0 0113 13a2.99 2.99 0 01-.879 2.121z" clip-rule="evenodd"/>
        </svg>
        <span class="animate-pulse">🔥</span>
        <span>Flash Sale: Up to <strong class="text-yellow-200">50% OFF</strong> on top brands today only!</span>
        <span class="animate-pulse">🔥</span>
        <svg class="w-4 h-4 shrink-0 animate-pulse" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1011.95-4.95c-.592-.591-.98-.985-1.348-1.467-.363-.476-.724-1.063-1.207-2.03zM12.12 15.12A3 3 0 017 13s.879.5 2.5.5c0-1 .5-4 1.25-4.5.5 1 .786 1.293 1.371 1.879A2.99 2.99 0 0113 13a2.99 2.99 0 01-.879 2.121z" clip-rule="evenodd"/>
        </svg>
    </div>
</div>

{{-- ========== HERO SECTION ========== --}}
<section class="hero-gradient relative overflow-hidden min-h-[90vh] flex items-center">
    {{-- Animated grid background --}}
    <div class="absolute inset-0 bg-grid opacity-20"></div>

    {{-- Glowing orb effects --}}
    <div class="absolute top-20 -left-20 w-96 h-96 bg-emerald-500/20 rounded-full blur-3xl"></div>
    <div class="absolute bottom-10 right-10 w-80 h-80 bg-yellow-500/10 rounded-full blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-32">
        <div class="grid md:grid-cols-2 gap-12 items-center">

            {{-- Left Content --}}
            <div class="space-y-8">
                {{-- Delivery Badge --}}
                <div class="inline-flex items-center gap-2 glass rounded-full px-4 py-2 animate-fadeInUp">
                    <svg class="w-4 h-4 text-emerald-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"/>
                    </svg>
                    <span class="text-sm font-medium text-white/90">Lightning Fast Delivery in <span class="text-emerald-400 font-bold">under 30 mins</span></span>
                </div>

                {{-- Main Headline --}}
                <h1 class="text-4xl md:text-6xl lg:text-7xl font-extrabold text-white leading-[1.1] animate-fadeInUp animate-delay-100">
                    Premium Products<br>
                    <span class="text-gradient">Delivered to You</span>
                </h1>

                {{-- Sub-text --}}
                <p class="text-lg text-slate-300 max-w-lg leading-relaxed animate-fadeInUp animate-delay-200">
                    Discover a curated selection of top-quality products at unbeatable prices. Shop smart, live better.
                </p>

                {{-- CTA Buttons --}}
                <div class="flex flex-wrap gap-4 animate-fadeInUp animate-delay-300">
                    <a href="{{ route('products.index') }}" class="group inline-flex items-center gap-2 px-8 py-4 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 text-white font-semibold rounded-2xl transition-all duration-300 btn-premium shadow-glow">
                        Start Shopping
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </a>
                    <a href="{{ route('about') }}" class="inline-flex items-center gap-2 px-8 py-4 glass hover:bg-white/20 text-white font-semibold rounded-2xl transition-all duration-300 btn-premium-outline">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        How It Works
                    </a>
                </div>

                {{-- Trust Bar --}}
                <div class="flex flex-wrap items-center gap-6 pt-4 animate-fadeInUp animate-delay-400">
                    <div class="flex -space-x-2">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-purple-400 to-purple-600 border-2 border-slate-800 flex items-center justify-center text-[10px] font-bold text-white">A</div>
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 border-2 border-slate-800 flex items-center justify-center text-[10px] font-bold text-white">B</div>
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-yellow-400 to-orange-600 border-2 border-slate-800 flex items-center justify-center text-[10px] font-bold text-white">C</div>
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-pink-400 to-rose-600 border-2 border-slate-800 flex items-center justify-center text-[10px] font-bold text-white">D</div>
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-emerald-400 to-emerald-600 border-2 border-slate-800 flex items-center justify-center text-[10px] font-bold text-white">E</div>
                    </div>
                    <div class="text-sm text-slate-400">
                        <span class="text-white font-bold">10K+</span> happy customers
                    </div>
                    <div class="flex items-center gap-1 text-yellow-400">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <span class="text-sm text-slate-400 ml-1">4.9/5</span>
                    </div>
                </div>
            </div>

            {{-- Right Illustration --}}
            <div class="hidden md:flex justify-center items-center animate-fadeInUp animate-delay-200">
                <div class="relative">
                    {{-- Main card stack illustration --}}
                    <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/20 to-yellow-500/20 rounded-full blur-3xl"></div>
                    <div class="relative animate-float">
                        {{-- Main floating card --}}
                        <div class="glass rounded-3xl p-8 w-80 mx-auto shadow-glass">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center shadow-lg">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-white">Your Order</p>
                                    <p class="text-xs text-white/50">Arriving in 25 mins</p>
                                </div>
                                <div class="ml-auto">
                                    <div class="flex items-center gap-1 text-emerald-400">
                                        <span class="text-xs font-semibold">On Time</span>
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                    </div>
                                </div>
                            </div>

                            {{-- Mock product items --}}
                            <div class="space-y-3">
                                <div class="flex items-center gap-3 p-3 rounded-2xl bg-white/5">
                                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-purple-400 to-purple-600"></div>
                                    <div class="flex-1">
                                        <div class="h-2.5 w-24 bg-white/10 rounded-full"></div>
                                        <div class="h-2 w-16 bg-white/5 rounded-full mt-1.5"></div>
                                    </div>
                                    <span class="text-xs font-semibold text-emerald-400">$24.99</span>
                                </div>
                                <div class="flex items-center gap-3 p-3 rounded-2xl bg-white/5">
                                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-400 to-blue-600"></div>
                                    <div class="flex-1">
                                        <div class="h-2.5 w-20 bg-white/10 rounded-full"></div>
                                        <div class="h-2 w-14 bg-white/5 rounded-full mt-1.5"></div>
                                    </div>
                                    <span class="text-xs font-semibold text-emerald-400">$49.99</span>
                                </div>
                                <div class="flex items-center gap-3 p-3 rounded-2xl bg-white/5">
                                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-yellow-400 to-orange-500"></div>
                                    <div class="flex-1">
                                        <div class="h-2.5 w-28 bg-white/10 rounded-full"></div>
                                        <div class="h-2 w-18 bg-white/5 rounded-full mt-1.5"></div>
                                    </div>
                                    <span class="text-xs font-semibold text-emerald-400">$14.99</span>
                                </div>
                            </div>

                            {{-- Progress bar --}}
                            <div class="mt-5 p-3 rounded-2xl bg-white/5">
                                <div class="flex justify-between text-xs text-white/50 mb-1.5">
                                    <span>Delivery Progress</span>
                                    <span>80%</span>
                                </div>
                                <div class="h-1.5 rounded-full bg-white/10 overflow-hidden">
                                    <div class="h-full w-4/5 rounded-full bg-gradient-to-r from-emerald-400 to-emerald-500 shimmer-bg"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ========== MARQUEE / FEATURES ========== --}}
<div class="bg-gradient-to-r from-emerald-50 via-white to-yellow-50 border-y border-slate-100 overflow-hidden py-4">
    <div class="flex animate-marquee gap-12 whitespace-nowrap">
        <div class="flex items-center gap-2 text-sm font-medium text-slate-600">
            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            Free Delivery over $50
        </div>
        <div class="flex items-center gap-2 text-sm font-medium text-slate-600">
            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            30 Min Express Delivery
        </div>
        <div class="flex items-center gap-2 text-sm font-medium text-slate-600">
            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
            Easy Returns
        </div>
        <div class="flex items-center gap-2 text-sm font-medium text-slate-600">
            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Best Price Guarantee
        </div>
        <div class="flex items-center gap-2 text-sm font-medium text-slate-600">
            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
            Secure Checkout
        </div>
        {{-- Duplicate for seamless loop --}}
        <div class="flex items-center gap-2 text-sm font-medium text-slate-600">
            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            Free Delivery over $50
        </div>
        <div class="flex items-center gap-2 text-sm font-medium text-slate-600">
            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            30 Min Express Delivery
        </div>
        <div class="flex items-center gap-2 text-sm font-medium text-slate-600">
            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
            Easy Returns
        </div>
        <div class="flex items-center gap-2 text-sm font-medium text-slate-600">
            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Best Price Guarantee
        </div>
        <div class="flex items-center gap-2 text-sm font-medium text-slate-600">
            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
            Secure Checkout
        </div>
    </div>
</div>

{{-- ========== FEATURED CATEGORIES (Blinkit/Zepto Style) ========== --}}
@php
    $categoryStyles = [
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

<section class="py-16 md:py-24 bg-gradient-to-b from-white to-emerald-50/20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-8 reveal">
            <div>
                <span class="inline-flex items-center gap-1.5 text-xs font-semibold tracking-widest uppercase text-emerald-600 bg-emerald-50 px-4 py-1.5 rounded-full mb-3">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16m-7 6h7"/></svg>
                    Categories
                </span>
                <h2 class="text-2xl md:text-3xl font-bold text-slate-900">Shop by Category</h2>
            </div>
            <a href="{{ route('categories.index') }}" class="hidden md:inline-flex items-center gap-1.5 text-sm font-semibold text-emerald-600 hover:text-emerald-700 transition-colors">
                View All
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        {{-- Desktop grid --}}
        <div class="hidden md:grid md:grid-cols-4 gap-5">
            @forelse(($categories ?? collect())->take(8) as $cat)
            @php $s = $categoryStyles[$loop->index % count($categoryStyles)]; @endphp
            <a href="{{ route('products.index', ['category' => $cat->id]) }}" class="group relative">
                <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br {{ $s['light'] }} p-6 transition-all duration-500 ease-out hover:scale-[1.03] hover:shadow-xl {{ $s['shadow'] }}">
                    {{-- Decorative half-circle bg --}}
                    <div class="absolute -top-8 -right-8 w-28 h-28 rounded-full bg-gradient-to-br {{ $s['grad'] }} opacity-10 group-hover:opacity-20 group-hover:scale-125 transition-all duration-500"></div>
                    <div class="absolute -bottom-6 -left-6 w-20 h-20 rounded-full bg-gradient-to-br {{ $s['grad'] }} opacity-5"></div>

                    <div class="relative flex flex-col items-center text-center">
                        <div class="w-16 h-16 rounded-2xl bg-gradient-to-br {{ $s['grad'] }} flex items-center justify-center text-2xl shadow-lg group-hover:scale-110 group-hover:shadow-xl transition-all duration-300">
                            {{ $s['emoji'] }}
                        </div>
                        <h6 class="text-sm font-bold text-slate-800 mt-3 group-hover:text-slate-900">{{ $cat->name }}</h6>
                        <p class="text-xs text-slate-400 mt-0.5 font-medium">{{ $cat->products_count ?? 0 }} items</p>
                    </div>

                    {{-- Glow on hover --}}
                    <div class="absolute inset-0 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none">
                        <div class="absolute inset-0 rounded-2xl bg-gradient-to-br {{ $s['grad'] }} opacity-[0.04]"></div>
                    </div>
                </div>
            </a>
            @empty
            @foreach($categoryStyles as $i => $demo)
            @if($loop->index >= 4) @break @endif
            <a href="{{ route('products.index') }}" class="group relative">
                <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br {{ $demo['light'] }} p-6 transition-all duration-500 ease-out hover:scale-[1.03] hover:shadow-xl {{ $demo['shadow'] }}">
                    <div class="absolute -top-8 -right-8 w-28 h-28 rounded-full bg-gradient-to-br {{ $demo['grad'] }} opacity-10 group-hover:opacity-20 group-hover:scale-125 transition-all duration-500"></div>
                    <div class="absolute -bottom-6 -left-6 w-20 h-20 rounded-full bg-gradient-to-br {{ $demo['grad'] }} opacity-5"></div>
                    <div class="relative flex flex-col items-center text-center">
                        <div class="w-16 h-16 rounded-2xl bg-gradient-to-br {{ $demo['grad'] }} flex items-center justify-center text-2xl shadow-lg group-hover:scale-110 group-hover:shadow-xl transition-all duration-300">
                            {{ $demo['emoji'] }}
                        </div>
                        <h6 class="text-sm font-bold text-slate-800 mt-3 group-hover:text-slate-900">Category {{ $i + 1 }}</h6>
                        <p class="text-xs text-slate-400 mt-0.5 font-medium">12 items</p>
                    </div>
                    <div class="absolute inset-0 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none">
                        <div class="absolute inset-0 rounded-2xl bg-gradient-to-br {{ $demo['grad'] }} opacity-[0.04]"></div>
                    </div>
                </div>
            </a>
            @endforeach
            @endforelse
        </div>

        {{-- Mobile horizontal scroll --}}
        <div class="md:hidden -mx-4 px-4 overflow-x-auto scrollbar-hide snap-x snap-mandatory">
            <div class="flex gap-3 pb-2">
                @forelse(($categories ?? collect())->take(8) as $cat)
                @php $s = $categoryStyles[$loop->index % count($categoryStyles)]; @endphp
                <a href="{{ route('products.index', ['category' => $cat->id]) }}" class="snap-start shrink-0 group">
                    <div class="w-28 relative overflow-hidden rounded-2xl bg-gradient-to-br {{ $s['light'] }} p-4 transition-all duration-300 active:scale-95">
                        <div class="absolute -top-6 -right-6 w-16 h-16 rounded-full bg-gradient-to-br {{ $s['grad'] }} opacity-10"></div>
                        <div class="relative flex flex-col items-center text-center">
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-br {{ $s['grad'] }} flex items-center justify-center text-xl shadow">
                                {{ $s['emoji'] }}
                            </div>
                            <span class="text-[11px] font-bold text-slate-800 mt-2 leading-tight">{{ \Illuminate\Support\Str::words($cat->name, 2, '') }}</span>
                            <span class="text-[10px] text-slate-400 font-medium">{{ $cat->products_count ?? 0 }}</span>
                        </div>
                    </div>
                </a>
                @empty
                @foreach($categoryStyles as $i => $demo)
                @if($loop->index >= 8) @break @endif
                <a href="{{ route('products.index') }}" class="snap-start shrink-0 group">
                    <div class="w-28 relative overflow-hidden rounded-2xl bg-gradient-to-br {{ $demo['light'] }} p-4 transition-all duration-300 active:scale-95">
                        <div class="absolute -top-6 -right-6 w-16 h-16 rounded-full bg-gradient-to-br {{ $demo['grad'] }} opacity-10"></div>
                        <div class="relative flex flex-col items-center text-center">
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-br {{ $demo['grad'] }} flex items-center justify-center text-xl shadow">
                                {{ $demo['emoji'] }}
                            </div>
                            <span class="text-[11px] font-bold text-slate-800 mt-2 leading-tight">Category {{ $i + 1 }}</span>
                            <span class="text-[10px] text-slate-400 font-medium">12</span>
                        </div>
                    </div>
                </a>
                @endforeach
                @endforelse
            </div>
        </div>
    </div>
</section>

{{-- ========== STATS BANNER ========== --}}
<section class="py-16 bg-premium-dark relative overflow-hidden">
    <div class="absolute inset-0 bg-grid opacity-20"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div class="reveal">
                <div class="text-3xl md:text-4xl font-extrabold text-white mb-1">10K+</div>
                <div class="text-sm text-slate-400">Products Listed</div>
            </div>
            <div class="reveal animate-delay-100">
                <div class="text-3xl md:text-4xl font-extrabold text-white mb-1">1M+</div>
                <div class="text-sm text-slate-400">Happy Customers</div>
            </div>
            <div class="reveal animate-delay-200">
                <div class="text-3xl md:text-4xl font-extrabold text-white mb-1">50K+</div>
                <div class="text-sm text-slate-400">Orders Delivered</div>
            </div>
            <div class="reveal animate-delay-300">
                <div class="text-3xl md:text-4xl font-extrabold text-white mb-1">4.9★</div>
                <div class="text-sm text-slate-400">Average Rating</div>
            </div>
        </div>
    </div>
</section>

{{-- ========== FEATURED PRODUCTS (Premium Ecommerce Cards) ========== --}}
@php
    $productGradients = [
        'from-violet-500/10 to-fuchsia-500/10',
        'from-sky-500/10 to-indigo-500/10',
        'from-amber-500/10 to-orange-500/10',
        'from-rose-500/10 to-pink-500/10',
        'from-emerald-500/10 to-teal-500/10',
        'from-blue-500/10 to-cyan-500/10',
        'from-purple-500/10 to-pink-500/10',
        'from-red-500/10 to-yellow-500/10',
    ];
@endphp

<section class="py-16 md:py-24 bg-gradient-to-b from-white via-white to-slate-50/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Section Header --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4 reveal">
            <div>
                <span class="inline-flex items-center gap-1.5 text-xs font-semibold tracking-widest uppercase text-emerald-600 bg-emerald-50 px-4 py-1.5 rounded-full mb-3">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                    Top Picks
                </span>
                <h2 class="text-2xl md:text-3xl font-bold text-slate-900">Featured Products</h2>
                <p class="text-slate-500 mt-1 text-sm">Handpicked favorites just for you</p>
            </div>
            <a href="{{ route('products.index') }}" class="group inline-flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-emerald-600 bg-emerald-50 hover:bg-emerald-100 rounded-xl transition-all duration-200 shrink-0">
                View All
                <svg class="w-4 h-4 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>

        {{-- Products Grid --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-5">
            @forelse(($featuredProducts ?? collect()) as $product)
            @php
                $g = $productGradients[$loop->index % count($productGradients)];
                $avgRating = $product->reviews_avg_rating ? round($product->reviews_avg_rating) : 0;
                $reviewCount = $product->reviews_count ?? 0;
                $originalPrice = $product->price * (1 + [0.15, 0.2, 0.25, 0.3, 0.35][$loop->index % 5]);
                $discountPercent = round((1 - $product->price / $originalPrice) * 100);
                $imgSrc = $product->image ? asset('storage/' . $product->image) : null;
            @endphp
            <div class="group reveal" style="animation-delay: {{ $loop->index * 0.08 }}s">
                <div class="relative rounded-xl md:rounded-2xl bg-white border border-slate-100 shadow-sm hover:shadow-xl hover:shadow-slate-200/60 transition-all duration-300 overflow-hidden h-full flex flex-col">

                    {{-- ===== IMAGE SECTION ===== --}}
                    <div class="relative bg-gradient-to-br {{ $g }} pt-3 px-3 pb-1 overflow-hidden">
                        <div class="aspect-square flex items-center justify-center overflow-hidden rounded-lg">
                            @if($imgSrc)
                                <img src="{{ $imgSrc }}" alt="{{ $product->name }}"
                                     class="w-full h-full object-cover transition-all duration-500 ease-out group-hover:scale-110"
                                     loading="lazy">
                            @else
                                <svg class="w-20 h-20 md:w-24 md:h-24 text-slate-300 transition-transform duration-500 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            @endif
                        </div>

                        {{-- Discount Badge --}}
                        <div class="absolute top-2 left-2 md:top-3 md:left-3">
                            <span class="px-2 py-0.5 md:px-2.5 md:py-1 text-[9px] md:text-[10px] font-bold text-white bg-gradient-to-r from-rose-500 to-pink-500 rounded-lg shadow-lg shadow-rose-500/20">
                                -{{ $discountPercent }}%
                            </span>
                        </div>

                        {{-- Wishlist Button --}}
                        <button class="absolute top-2 right-2 md:top-3 md:right-3 w-7 h-7 md:w-8 md:h-8 rounded-full bg-white/90 backdrop-blur-sm flex items-center justify-center text-slate-400 hover:text-rose-500 hover:bg-rose-50 transition-all duration-200 shadow-sm translate-x-10 opacity-0 group-hover:translate-x-0 group-hover:opacity-100">
                            <svg class="w-3.5 h-3.5 md:w-4 md:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                        </button>

                        {{-- Quick View Overlay --}}
                        <div class="absolute inset-x-3 bottom-1 opacity-0 translate-y-2 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">
                            <button class="w-full py-1.5 md:py-2 text-[10px] md:text-xs font-semibold text-slate-800 bg-white/90 backdrop-blur-sm hover:bg-white rounded-lg transition-colors shadow-sm">
                                Quick View
                            </button>
                        </div>
                    </div>

                    {{-- ===== CONTENT SECTION ===== --}}
                    <div class="p-3 md:p-4 flex flex-col flex-1 gap-1.5 md:gap-2">
                        {{-- Category tag --}}
                        @if($product->category)
                        <span class="text-[10px] font-medium text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full w-fit">{{ $product->category->name }}</span>
                        @endif

                        {{-- Product Name --}}
                        <h6 class="text-xs md:text-sm font-semibold text-slate-800 leading-snug line-clamp-2 group-hover:text-emerald-600 transition-colors">
                            {{ $product->name }}
                        </h6>

                        {{-- Rating Stars --}}
                        <div class="flex items-center gap-1">
                            <div class="flex">
                                @for ($s = 1; $s <= 5; $s++)
                                    <svg class="w-2.5 h-2.5 md:w-3 md:h-3 {{ $s <= $avgRating ? 'text-yellow-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>
                            <span class="text-[9px] md:text-[10px] text-slate-400 font-medium">({{ $reviewCount }})</span>
                        </div>

                        {{-- Price & Add to Cart --}}
                        <div class="flex items-center justify-between mt-auto pt-2 md:pt-3 border-t border-slate-50">
                            <div class="flex flex-col leading-tight">
                                <span class="text-xs md:text-base font-bold text-slate-900">${{ number_format($product->price, 2) }}</span>
                                <span class="text-[9px] md:text-[11px] text-slate-400 line-through">${{ number_format($originalPrice, 2) }}</span>
                            </div>
                            <form action="{{ route('cart.store') }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="w-8 h-8 md:w-9 md:h-9 rounded-xl bg-emerald-50 hover:bg-emerald-500 flex items-center justify-center text-emerald-600 hover:text-white transition-all duration-200 shadow-sm hover:shadow-emerald-500/20 active:scale-95">
                                    <svg class="w-3.5 h-3.5 md:w-4 md:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            {{-- Fallback demo products --}}
            @for ($i = 1; $i <= 4; $i++)
            @php
                $demoPrices = [24.99, 49.99, 14.99, 89.99];
                $demoOriginals = [34.99, 69.99, 19.99, 129.99];
                $demoDiscounts = [29, 29, 25, 30];
                $g = $productGradients[($i - 1) % count($productGradients)];
            @endphp
            <div class="group reveal" style="animation-delay: {{ ($i - 1) * 0.08 }}s">
                <div class="relative rounded-xl md:rounded-2xl bg-white border border-slate-100 shadow-sm hover:shadow-xl hover:shadow-slate-200/60 transition-all duration-300 overflow-hidden h-full flex flex-col">
                    <div class="relative bg-gradient-to-br {{ $g }} pt-3 px-3 pb-1 overflow-hidden">
                        <div class="aspect-square flex items-center justify-center">
                            <svg class="w-20 h-20 md:w-24 md:h-24 text-slate-300 transition-transform duration-500 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="absolute top-2 left-2 md:top-3 md:left-3">
                            <span class="px-2 py-0.5 md:px-2.5 md:py-1 text-[9px] md:text-[10px] font-bold text-white bg-gradient-to-r from-rose-500 to-pink-500 rounded-lg shadow-lg shadow-rose-500/20">-{{ $demoDiscounts[$i-1] }}%</span>
                        </div>
                        <button class="absolute top-2 right-2 md:top-3 md:right-3 w-7 h-7 md:w-8 md:h-8 rounded-full bg-white/90 backdrop-blur-sm flex items-center justify-center text-slate-400 hover:text-rose-500 hover:bg-rose-50 transition-all duration-200 shadow-sm translate-x-10 opacity-0 group-hover:translate-x-0 group-hover:opacity-100">
                            <svg class="w-3.5 h-3.5 md:w-4 md:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                        <div class="absolute inset-x-3 bottom-1 opacity-0 translate-y-2 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">
                            <button class="w-full py-1.5 md:py-2 text-[10px] md:text-xs font-semibold text-slate-800 bg-white/90 backdrop-blur-sm hover:bg-white rounded-lg transition-colors shadow-sm">Quick View</button>
                        </div>
                    </div>
                    <div class="p-3 md:p-4 flex flex-col flex-1 gap-1.5 md:gap-2">
                        <span class="text-[10px] font-medium text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full w-fit">Category</span>
                        <h6 class="text-xs md:text-sm font-semibold text-slate-800 leading-snug line-clamp-2 group-hover:text-emerald-600 transition-colors">Premium Product {{ $i }}</h6>
                        <div class="flex items-center gap-1">
                            <div class="flex">
                                @for ($s = 1; $s <= 5; $s++)
                                <svg class="w-2.5 h-2.5 md:w-3 md:h-3 {{ $s <= 4 ? 'text-yellow-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @endfor
                            </div>
                            <span class="text-[9px] md:text-[10px] text-slate-400 font-medium">(24)</span>
                        </div>
                        <div class="flex items-center justify-between mt-auto pt-2 md:pt-3 border-t border-slate-50">
                            <div class="flex flex-col leading-tight">
                                <span class="text-xs md:text-base font-bold text-slate-900">${{ number_format($demoPrices[$i-1], 2) }}</span>
                                <span class="text-[9px] md:text-[11px] text-slate-400 line-through">${{ number_format($demoOriginals[$i-1], 2) }}</span>
                            </div>
                            <button class="w-8 h-8 md:w-9 md:h-9 rounded-xl bg-emerald-50 hover:bg-emerald-500 flex items-center justify-center text-emerald-600 hover:text-white transition-all duration-200 shadow-sm hover:shadow-emerald-500/20 active:scale-95">
                                <svg class="w-3.5 h-3.5 md:w-4 md:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @endfor
            @endforelse
        </div>
    </div>
</section>

{{-- ========== FLASH SALE BANNER ========== --}}
<section class="py-16 md:py-20 bg-gradient-to-br from-rose-600 via-red-500 to-pink-600 relative overflow-hidden">
    <div class="absolute inset-0 bg-grid opacity-10"></div>
    <div class="absolute top-0 left-1/3 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-1/4 w-48 h-48 bg-yellow-400/10 rounded-full blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row items-center justify-between gap-8">
            <div class="flex-1 text-center lg:text-left reveal">
                <div class="inline-flex items-center gap-2 bg-white/15 rounded-full px-4 py-1.5 mb-4">
                    <span class="pulse-dot"></span>
                    <span class="text-xs font-semibold text-white/90 uppercase tracking-wider">Flash Sale</span>
                </div>
                <h2 class="text-3xl md:text-5xl font-extrabold text-white leading-tight mb-3">
                    Up to <span class="text-yellow-300">70% Off</span>
                </h2>
                <p class="text-white/80 max-w-lg text-sm md:text-base">Hurry! Limited-time deals on top brands. Grab your favorites before they're gone.</p>

                {{-- Countdown Timer --}}
                <div class="flex items-center gap-3 mt-6">
                    <span class="text-sm font-medium text-white/80">Ends in:</span>
                    <div class="flex items-center gap-1.5">
                        <div class="countdown-flip">
                            <span class="text-lg md:text-2xl font-bold text-white tabular-nums" id="hours">16</span>
                        </div>
                        <span class="text-white/60 text-lg font-bold">:</span>
                        <div class="countdown-flip">
                            <span class="text-lg md:text-2xl font-bold text-white tabular-nums" id="minutes">45</span>
                        </div>
                        <span class="text-white/60 text-lg font-bold">:</span>
                        <div class="countdown-flip">
                            <span class="text-lg md:text-2xl font-bold text-white tabular-nums" id="seconds">30</span>
                        </div>
                    </div>
                </div>

                <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 mt-6 px-8 py-3.5 bg-white text-rose-600 font-bold rounded-2xl hover:bg-yellow-50 hover:scale-105 transition-all duration-300 shadow-xl active:scale-95">
                    Shop Flash Sale
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
            </div>

            <div class="flex-1 flex justify-center reveal animate-delay-200">
                <div class="relative">
                    <div class="absolute inset-0 bg-yellow-400/20 rounded-full blur-2xl"></div>
                    <div class="relative grid grid-cols-2 gap-3">
                        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-5 text-center border border-white/10 animate-bounce-gentle" style="animation-delay: 0s">
                            <span class="text-3xl">📱</span>
                            <p class="text-xs font-semibold text-white mt-1">Electronics</p>
                            <span class="text-[10px] text-yellow-300 font-bold">UP TO 60%</span>
                        </div>
                        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-5 text-center border border-white/10 animate-bounce-gentle" style="animation-delay: 0.3s">
                            <span class="text-3xl">👗</span>
                            <p class="text-xs font-semibold text-white mt-1">Fashion</p>
                            <span class="text-[10px] text-yellow-300 font-bold">UP TO 70%</span>
                        </div>
                        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-5 text-center border border-white/10 animate-bounce-gentle" style="animation-delay: 0.6s">
                            <span class="text-3xl">🏠</span>
                            <p class="text-xs font-semibold text-white mt-1">Home</p>
                            <span class="text-[10px] text-yellow-300 font-bold">UP TO 50%</span>
                        </div>
                        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-5 text-center border border-white/10 animate-bounce-gentle" style="animation-delay: 0.9s">
                            <span class="text-3xl">⚽</span>
                            <p class="text-xs font-semibold text-white mt-1">Sports</p>
                            <span class="text-[10px] text-yellow-300 font-bold">UP TO 40%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    (function() {
        let h = 16, m = 45, s = 30;
        setInterval(() => {
            s--;
            if (s < 0) { s = 59; m--; }
            if (m < 0) { m = 59; h--; }
            if (h < 0) { h = 23; }
            document.getElementById('hours').textContent = String(h).padStart(2, '0');
            document.getElementById('minutes').textContent = String(m).padStart(2, '0');
            document.getElementById('seconds').textContent = String(s).padStart(2, '0');
        }, 1000);
    })();
    </script>
</section>

{{-- ========== TRENDING PRODUCTS ========== --}}
@php
    $tGradients = [
        'from-violet-500/10 to-fuchsia-500/10',
        'from-sky-500/10 to-indigo-500/10',
        'from-amber-500/10 to-orange-500/10',
        'from-rose-500/10 to-pink-500/10',
        'from-emerald-500/10 to-teal-500/10',
        'from-blue-500/10 to-cyan-500/10',
        'from-purple-500/10 to-pink-500/10',
        'from-red-500/10 to-yellow-500/10',
    ];
@endphp

<section class="py-16 md:py-24 bg-gradient-to-b from-slate-50/50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4 reveal">
            <div>
                <span class="inline-flex items-center gap-1.5 text-xs font-semibold tracking-widest uppercase text-emerald-600 bg-emerald-50 px-4 py-1.5 rounded-full mb-3">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    Trending Now
                </span>
                <h2 class="text-2xl md:text-3xl font-bold text-slate-900">Hot Products</h2>
                <p class="text-slate-500 mt-1 text-sm">Most popular items customers love</p>
            </div>
            <a href="{{ route('products.index') }}" class="group inline-flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-emerald-600 bg-emerald-50 hover:bg-emerald-100 rounded-xl transition-all duration-200 shrink-0">
                View All Trending
                <svg class="w-4 h-4 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>

        {{-- Desktop Grid --}}
        <div class="hidden md:grid md:grid-cols-4 gap-5">
            @forelse(($trendingProducts ?? collect()) as $product)
            @php
                $g = $tGradients[$loop->index % count($tGradients)];
                $avgRating = $product->reviews_avg_rating ? round($product->reviews_avg_rating) : 0;
                $reviewCount = $product->reviews_count ?? 0;
                $originalPrice = $product->price * (1 + [0.15, 0.2, 0.25, 0.3, 0.35][$loop->index % 5]);
                $discountPercent = round((1 - $product->price / $originalPrice) * 100);
                $imgSrc = $product->image ? asset('storage/' . $product->image) : null;
            @endphp
            <div class="group reveal" style="animation-delay: {{ $loop->index * 0.08 }}s">
                <div class="relative rounded-2xl bg-white border border-slate-100 shadow-sm hover:shadow-xl hover:shadow-slate-200/60 transition-all duration-300 overflow-hidden h-full flex flex-col">
                    <div class="relative bg-gradient-to-br {{ $g }} pt-3 px-3 pb-1 overflow-hidden">
                        <div class="aspect-square flex items-center justify-center overflow-hidden rounded-lg">
                            @if($imgSrc)
                                <img src="{{ $imgSrc }}" alt="{{ $product->name }}" class="w-full h-full object-cover transition-all duration-500 ease-out group-hover:scale-110" loading="lazy">
                            @else
                                <svg class="w-20 h-20 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            @endif
                        </div>
                        <div class="absolute top-2 left-2 md:top-3 md:left-3">
                            <span class="px-2 py-0.5 md:px-2.5 md:py-1 text-[9px] md:text-[10px] font-bold text-white bg-gradient-to-r from-rose-500 to-pink-500 rounded-lg shadow-lg shadow-rose-500/20">-{{ $discountPercent }}%</span>
                        </div>
                        <button class="absolute top-2 right-2 md:top-3 md:right-3 w-7 h-7 md:w-8 md:h-8 rounded-full bg-white/90 backdrop-blur-sm flex items-center justify-center text-slate-400 hover:text-rose-500 hover:bg-rose-50 transition-all duration-200 shadow-sm translate-x-10 opacity-0 group-hover:translate-x-0 group-hover:opacity-100">
                            <svg class="w-3.5 h-3.5 md:w-4 md:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                        <div class="absolute inset-x-3 bottom-1 opacity-0 translate-y-2 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">
                            <button class="w-full py-1.5 md:py-2 text-[10px] md:text-xs font-semibold text-slate-800 bg-white/90 backdrop-blur-sm hover:bg-white rounded-lg transition-colors shadow-sm">Quick View</button>
                        </div>
                    </div>
                    <div class="p-3 md:p-4 flex flex-col flex-1 gap-1.5 md:gap-2">
                        @if($product->category)
                        <span class="text-[10px] font-medium text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full w-fit">{{ $product->category->name }}</span>
                        @endif
                        <h6 class="text-xs md:text-sm font-semibold text-slate-800 leading-snug line-clamp-2 group-hover:text-emerald-600 transition-colors">{{ $product->name }}</h6>
                        <div class="flex items-center gap-1">
                            <div class="flex">
                                @for ($s = 1; $s <= 5; $s++)
                                <svg class="w-2.5 h-2.5 md:w-3 md:h-3 {{ $s <= $avgRating ? 'text-yellow-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @endfor
                            </div>
                            <span class="text-[9px] md:text-[10px] text-slate-400 font-medium">({{ $reviewCount }})</span>
                        </div>
                        <div class="flex items-center justify-between mt-auto pt-2 md:pt-3 border-t border-slate-50">
                            <div class="flex flex-col leading-tight">
                                <span class="text-xs md:text-base font-bold text-slate-900">${{ number_format($product->price, 2) }}</span>
                                <span class="text-[9px] md:text-[11px] text-slate-400 line-through">${{ number_format($originalPrice, 2) }}</span>
                            </div>
                            <form action="{{ route('cart.store') }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="w-8 h-8 md:w-9 md:h-9 rounded-xl bg-emerald-50 hover:bg-emerald-500 flex items-center justify-center text-emerald-600 hover:text-white transition-all duration-200 shadow-sm hover:shadow-emerald-500/20 active:scale-95">
                                    <svg class="w-3.5 h-3.5 md:w-4 md:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            @for ($i = 1; $i <= 4; $i++)
            @php
                $tPrices = [19.99, 59.99, 34.99, 74.99];
                $tOrig = [29.99, 89.99, 49.99, 109.99];
                $tDisc = [33, 33, 30, 31];
            @endphp
            <div class="group reveal" style="animation-delay: {{ ($i - 1) * 0.08 }}s">
                <div class="relative rounded-2xl bg-white border border-slate-100 shadow-sm hover:shadow-xl hover:shadow-slate-200/60 transition-all duration-300 overflow-hidden h-full flex flex-col">
                    <div class="relative bg-gradient-to-br {{ $tGradients[($i-1) % 4] }} pt-3 px-3 pb-1 overflow-hidden">
                        <div class="aspect-square flex items-center justify-center"><svg class="w-20 h-20 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div>
                        <div class="absolute top-2 left-2 md:top-3 md:left-3"><span class="px-2 py-0.5 md:px-2.5 md:py-1 text-[9px] md:text-[10px] font-bold text-white bg-gradient-to-r from-rose-500 to-pink-500 rounded-lg shadow-lg shadow-rose-500/20">-{{ $tDisc[$i-1] }}%</span></div>
                        <button class="absolute top-2 right-2 md:top-3 md:right-3 w-7 h-7 md:w-8 md:h-8 rounded-full bg-white/90 backdrop-blur-sm flex items-center justify-center text-slate-400 hover:text-rose-500 hover:bg-rose-50 transition-all duration-200 shadow-sm translate-x-10 opacity-0 group-hover:translate-x-0 group-hover:opacity-100"><svg class="w-3.5 h-3.5 md:w-4 md:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg></button>
                        <div class="absolute inset-x-3 bottom-1 opacity-0 translate-y-2 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300"><button class="w-full py-1.5 md:py-2 text-[10px] md:text-xs font-semibold text-slate-800 bg-white/90 backdrop-blur-sm hover:bg-white rounded-lg transition-colors shadow-sm">Quick View</button></div>
                    </div>
                    <div class="p-3 md:p-4 flex flex-col flex-1 gap-1.5 md:gap-2">
                        <span class="text-[10px] font-medium text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full w-fit">Trending</span>
                        <h6 class="text-xs md:text-sm font-semibold text-slate-800 leading-snug line-clamp-2 group-hover:text-emerald-600 transition-colors">Trending Product {{ $i }}</h6>
                        <div class="flex items-center gap-1"><div class="flex">@for ($s = 1; $s <= 5; $s++)<svg class="w-2.5 h-2.5 md:w-3 md:h-3 {{ $s <= 4 ? 'text-yellow-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>@endfor</div><span class="text-[9px] md:text-[10px] text-slate-400 font-medium">(24)</span></div>
                        <div class="flex items-center justify-between mt-auto pt-2 md:pt-3 border-t border-slate-50">
                            <div class="flex flex-col leading-tight"><span class="text-xs md:text-base font-bold text-slate-900">${{ number_format($tPrices[$i-1], 2) }}</span><span class="text-[9px] md:text-[11px] text-slate-400 line-through">${{ number_format($tOrig[$i-1], 2) }}</span></div>
                            <button class="w-8 h-8 md:w-9 md:h-9 rounded-xl bg-emerald-50 hover:bg-emerald-500 flex items-center justify-center text-emerald-600 hover:text-white transition-all duration-200 shadow-sm hover:shadow-emerald-500/20 active:scale-95"><svg class="w-3.5 h-3.5 md:w-4 md:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg></button>
                        </div>
                    </div>
                </div>
            </div>
            @endfor
            @endforelse
        </div>

        {{-- Mobile Horizontal Scroll --}}
        <div class="md:hidden -mx-4 px-4 overflow-x-auto scrollbar-hide snap-x snap-mandatory">
            <div class="flex gap-3 pb-2">
                @forelse(($trendingProducts ?? collect()) as $product)
                @php
                    $avgRating = $product->reviews_avg_rating ? round($product->reviews_avg_rating) : 0;
                    $reviewCount = $product->reviews_count ?? 0;
                    $imgSrc = $product->image ? asset('storage/' . $product->image) : null;
                    $discountPercent = round((1 - $product->price / ($product->price * 1.25)) * 100);
                @endphp
                <div class="snap-start shrink-0 w-44">
                    <div class="rounded-xl bg-white border border-slate-100 shadow-sm overflow-hidden">
                        <div class="relative aspect-square bg-slate-50">
                            @if($imgSrc)
                                <img src="{{ $imgSrc }}" alt="{{ $product->name }}" class="w-full h-full object-cover" loading="lazy">
                            @else
                                <div class="w-full h-full flex items-center justify-center"><svg class="w-12 h-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div>
                            @endif
                            <span class="absolute top-1.5 left-1.5 px-1.5 py-0.5 text-[8px] font-bold text-white bg-gradient-to-r from-rose-500 to-pink-500 rounded-md">-{{ $discountPercent }}%</span>
                        </div>
                        <div class="p-2.5">
                            <h6 class="text-[11px] font-semibold text-slate-800 line-clamp-1">{{ $product->name }}</h6>
                            <div class="flex items-center justify-between mt-1.5">
                                <span class="text-xs font-bold text-slate-900">${{ number_format($product->price, 2) }}</span>
                                <button class="w-6 h-6 rounded-lg bg-emerald-50 flex items-center justify-center text-emerald-600"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg></button>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                @for ($i = 1; $i <= 4; $i++)
                <div class="snap-start shrink-0 w-44">
                    <div class="rounded-xl bg-white border border-slate-100 shadow-sm overflow-hidden">
                        <div class="aspect-square bg-slate-50 flex items-center justify-center"><svg class="w-12 h-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div>
                        <div class="p-2.5">
                            <h6 class="text-[11px] font-semibold text-slate-800 line-clamp-1">Hot Product {{ $i }}</h6>
                            <div class="flex items-center justify-between mt-1.5">
                                <span class="text-xs font-bold text-slate-900">${{ number_format([15.99, 45.99, 29.99, 89.99][$i-1], 2) }}</span>
                                <button class="w-6 h-6 rounded-lg bg-emerald-50 flex items-center justify-center text-emerald-600"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg></button>
                            </div>
                        </div>
                    </div>
                </div>
                @endfor
                @endforelse
            </div>
        </div>
    </div>
</section>

{{-- ========== TESTIMONIALS ========== --}}
<section class="py-16 md:py-24 bg-white relative overflow-hidden">
    <div class="absolute top-0 right-0 w-96 h-96 bg-emerald-50/50 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
    <div class="absolute bottom-0 left-0 w-80 h-80 bg-yellow-50/50 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 reveal">
            <span class="inline-flex items-center gap-1.5 text-xs font-semibold tracking-widest uppercase text-emerald-600 bg-emerald-50 px-4 py-1.5 rounded-full mb-3">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"/></svg>
                Testimonials
            </span>
            <h2 class="text-2xl md:text-3xl font-bold text-slate-900">What Our Customers Say</h2>
            <p class="text-slate-500 mt-1 text-sm">Real reviews from real people</p>
        </div>

        <div class="grid md:grid-cols-3 gap-5">
            @forelse(($testimonials ?? collect()) as $review)
            @php
                $user = $review->user;
                $name = $user ? $user->name : 'Anonymous';
                $initial = substr($name, 0, 1);
                $avatarColors = ['from-emerald-500 to-teal-500', 'from-blue-500 to-indigo-500', 'from-pink-500 to-rose-500', 'from-amber-500 to-orange-500', 'from-violet-500 to-purple-500'];
                $ac = $avatarColors[$loop->index % count($avatarColors)];
            @endphp
            <div class="reveal rounded-2xl bg-white border border-slate-100 shadow-sm hover:shadow-lg hover:shadow-slate-200/60 transition-all duration-300 p-6 md:p-8" style="animation-delay: {{ $loop->index * 0.1 }}s">
                <div class="flex items-center gap-1 mb-3">
                    @for ($s = 1; $s <= 5; $s++)
                    <svg class="w-4 h-4 {{ $s <= $review->rating ? 'text-yellow-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                </div>
                <p class="text-sm text-slate-600 leading-relaxed mb-5 line-clamp-4">&ldquo;{{ $review->comment }}&rdquo;</p>
                <div class="flex items-center gap-3 pt-4 border-t border-slate-50">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br {{ $ac }} flex items-center justify-center text-sm font-bold text-white shrink-0">{{ $initial }}</div>
                    <div>
                        <p class="text-sm font-semibold text-slate-800">{{ $name }}</p>
                        @if($review->product)
                        <p class="text-[11px] text-slate-400">verified buyer &middot; {{ $review->product->name }}</p>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            @foreach([
                ['name' => 'Sarah M.', 'rating' => 5, 'comment' => 'Absolutely love this store! The quality exceeded my expectations and delivery was incredibly fast. Will definitely be ordering again.', 'color' => 'from-emerald-500 to-teal-500'],
                ['name' => 'James K.', 'rating' => 5, 'comment' => 'Best online shopping experience I have had in years. The product arrived within 24 hours and was exactly as described. Highly recommended!', 'color' => 'from-blue-500 to-indigo-500'],
                ['name' => 'Emily R.', 'rating' => 4, 'comment' => 'Great selection of products at amazing prices. Customer service was super helpful when I needed assistance with my order. Five stars!', 'color' => 'from-pink-500 to-rose-500'],
            ] as $t)
            <div class="reveal rounded-2xl bg-white border border-slate-100 shadow-sm hover:shadow-lg hover:shadow-slate-200/60 transition-all duration-300 p-6 md:p-8" style="animation-delay: {{ $loop->index * 0.1 }}s">
                <div class="flex items-center gap-1 mb-3">
                    @for ($s = 1; $s <= 5; $s++)
                    <svg class="w-4 h-4 {{ $s <= $t['rating'] ? 'text-yellow-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                </div>
                <p class="text-sm text-slate-600 leading-relaxed mb-5 line-clamp-4">&ldquo;{{ $t['comment'] }}&rdquo;</p>
                <div class="flex items-center gap-3 pt-4 border-t border-slate-50">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br {{ $t['color'] }} flex items-center justify-center text-sm font-bold text-white shrink-0">{{ substr($t['name'], 0, 1) }}</div>
                    <div>
                        <p class="text-sm font-semibold text-slate-800">{{ $t['name'] }}</p>
                        <p class="text-[11px] text-slate-400">verified buyer</p>
                    </div>
                </div>
            </div>
            @endforeach
            @endforelse
        </div>
    </div>
</section>

{{-- ========== DELIVERY FEATURES ========== --}}
<section class="py-14 md:py-20 bg-gradient-to-b from-slate-50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10 reveal">
            <span class="inline-flex items-center gap-1.5 text-xs font-semibold tracking-widest uppercase text-emerald-600 bg-emerald-50 px-4 py-1.5 rounded-full mb-3">
                Why Choose Us
            </span>
            <h2 class="text-2xl md:text-3xl font-bold text-slate-900">We Make Shopping Better</h2>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
            @foreach([
                ['icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'title' => 'Lightning Fast', 'desc' => 'Delivery in under 30 minutes', 'color' => 'from-emerald-500 to-teal-500', 'bg' => 'bg-emerald-50'],
                ['icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'title' => 'Secure Payments', 'desc' => '100% secure checkout', 'color' => 'from-blue-500 to-indigo-500', 'bg' => 'bg-blue-50'],
                ['icon' => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15', 'title' => 'Easy Returns', 'desc' => '30-day return policy', 'color' => 'from-amber-500 to-orange-500', 'bg' => 'bg-amber-50'],
                ['icon' => 'M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z', 'title' => '24/7 Support', 'desc' => 'Dedicated support team', 'color' => 'from-purple-500 to-pink-500', 'bg' => 'bg-purple-50'],
            ] as $f)
            <div class="reveal rounded-2xl bg-white border border-slate-100 shadow-sm hover:shadow-lg hover:shadow-slate-200/60 transition-all duration-300 p-6 md:p-8 text-center card-hover" style="animation-delay: {{ $loop->index * 0.1 }}s">
                <div class="w-14 h-14 mx-auto rounded-2xl {{ $f['bg'] }} flex items-center justify-center mb-4 transition-transform duration-300 group-hover:scale-110">
                    <svg class="w-7 h-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $f['icon'] }}"/></svg>
                </div>
                <h6 class="text-sm font-bold text-slate-800 mb-1">{{ $f['title'] }}</h6>
                <p class="text-xs text-slate-400">{{ $f['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ========== APP DOWNLOAD BANNER ========== --}}
<section class="relative overflow-hidden py-16 md:py-24">
    <div class="absolute inset-0 bg-gradient-to-br from-premium-dark via-slate-800 to-emerald-950"></div>
    <div class="absolute inset-0 bg-grid opacity-[0.12]"></div>
    <div class="absolute top-10 left-10 w-72 h-72 bg-emerald-500/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-10 right-10 w-72 h-72 bg-yellow-500/10 rounded-full blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row items-center gap-12">
            <div class="flex-1 text-center lg:text-left reveal">
                <span class="inline-flex items-center gap-1.5 text-xs font-semibold tracking-widest uppercase text-emerald-400 bg-emerald-500/10 px-4 py-1.5 rounded-full mb-4">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    Mobile App
                </span>
                <h2 class="text-3xl md:text-5xl font-extrabold text-white leading-tight mb-4">Shop on the Go</h2>
                <p class="text-slate-400 max-w-md mx-auto lg:mx-0 mb-8">Get the best experience with our mobile app. Exclusive app-only deals, instant notifications, and one-tap checkout.</p>

                <div class="flex flex-wrap justify-center lg:justify-start gap-3">
                    <a href="#" class="inline-flex items-center gap-3 px-6 py-3.5 bg-white/10 hover:bg-white/20 rounded-2xl border border-white/10 transition-all duration-200 group">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M17.05 20.28c-.98.95-2.05.8-3.08.35-1.09-.46-2.09-.48-3.24 0-1.44.62-2.2.44-3.06-.35C2.79 15.25 3.51 7.59 9.05 7.31c1.35.07 2.29.74 3.08.8 1.18-.24 2.31-.93 3.57-.84 1.51.12 2.65.72 3.4 1.8-3.12 1.87-2.38 5.98.48 7.13-.57 1.5-1.31 2.99-2.54 4.09zM12.03 7.25c-.15-2.23 1.66-4.07 3.74-4.25.29 2.58-2.34 4.5-3.74 4.25z"/></svg>
                        <div class="text-left">
                            <span class="text-[9px] text-slate-400 group-hover:text-slate-200 block leading-tight">Download on the</span>
                            <span class="text-sm font-bold text-white">App Store</span>
                        </div>
                    </a>
                    <a href="#" class="inline-flex items-center gap-3 px-6 py-3.5 bg-white/10 hover:bg-white/20 rounded-2xl border border-white/10 transition-all duration-200 group">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M3.609 1.814L13.792 12 3.61 22.186a.996.996 0 01-.61-.92V2.734a1 1 0 01.609-.92zm10.89 10.893l2.302 2.302-10.937 6.333 8.635-8.635zm3.199-3.199l2.807 1.626a1 1 0 010 1.732l-2.807 1.626L15.206 12l2.492-2.492zM5.864 2.658L16.8 8.99l-2.302 2.302-8.634-8.634z"/></svg>
                        <div class="text-left">
                            <span class="text-[9px] text-slate-400 group-hover:text-slate-200 block leading-tight">Get it on</span>
                            <span class="text-sm font-bold text-white">Google Play</span>
                        </div>
                    </a>
                </div>

                <div class="flex items-center gap-6 mt-8 justify-center lg:justify-start">
                    <div class="flex -space-x-2">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-emerald-400 to-emerald-600 border-2 border-slate-800 flex items-center justify-center text-[9px] font-bold text-white">5K</div>
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 border-2 border-slate-800 flex items-center justify-center text-[9px] font-bold text-white">10K</div>
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-yellow-400 to-orange-600 border-2 border-slate-800 flex items-center justify-center text-[9px] font-bold text-white">50K</div>
                    </div>
                    <div class="text-sm">
                        <span class="text-white font-bold">100K+</span>
                        <span class="text-slate-400 ml-1">app downloads</span>
                    </div>
                    <div class="flex items-center gap-0.5 text-yellow-400">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <span class="text-xs text-slate-400 ml-1">4.8</span>
                    </div>
                </div>
            </div>

            <div class="flex-1 flex justify-center reveal animate-delay-200">
                <div class="relative">
                    <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/20 to-yellow-500/20 rounded-[3rem] blur-3xl"></div>
                    <div class="relative">
                        {{-- Phone mockup --}}
                        <div class="w-56 md:w-64 bg-slate-900 rounded-[2.5rem] p-3 shadow-2xl border border-slate-700/50">
                            <div class="bg-slate-800 rounded-[2rem] overflow-hidden">
                                {{-- Status bar --}}
                                <div class="flex items-center justify-between px-5 pt-5 pb-2">
                                    <span class="text-[10px] font-semibold text-white">9:41</span>
                                    <div class="flex items-center gap-1">
                                        <div class="w-3.5 h-2 rounded-sm border border-white/30 relative overflow-hidden">
                                            <div class="absolute inset-0.5 right-1 bg-emerald-400 rounded-sm"></div>
                                        </div>
                                        <svg class="w-3 h-3 text-white/60" viewBox="0 0 24 24" fill="currentColor"><path d="M1 9l2 2c4.97-4.97 13.03-4.97 18 0l2-2C16.93 2.93 7.08 2.93 1 9zm8 8l3 3 3-3c-1.65-1.66-4.34-1.66-6 0zm-4-4l2 2c2.76-2.76 7.24-2.76 10 0l2-2C15.14 9.14 8.87 9.14 5 13z"/></svg>
                                    </div>
                                </div>

                                {{-- App content --}}
                                <div class="px-4 pb-4">
                                    <div class="flex items-center gap-2 mb-4">
                                        <div class="w-6 h-6 rounded-lg bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center">
                                            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                        </div>
                                        <span class="text-[11px] font-bold text-white">ShopApp</span>
                                    </div>

                                    {{-- Search bar --}}
                                    <div class="flex items-center gap-2 bg-white/10 rounded-xl px-3 py-2 mb-3">
                                        <svg class="w-3 h-3 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                        <span class="text-[9px] text-white/40">Search products...</span>
                                    </div>

                                    {{-- Banner --}}
                                    <div class="bg-gradient-to-r from-emerald-500 to-emerald-600 rounded-xl p-3 mb-3">
                                        <span class="text-[8px] font-bold text-white uppercase tracking-wider">Flash Sale</span>
                                        <p class="text-[11px] font-bold text-white mt-0.5">Up to 50% Off</p>
                                    </div>

                                    {{-- Product tiles --}}
                                    <div class="grid grid-cols-2 gap-2">
                                        <div class="bg-white/5 rounded-xl p-2 text-center">
                                            <div class="w-full aspect-square bg-white/10 rounded-lg mb-1"></div>
                                            <div class="h-1.5 w-12 bg-white/10 rounded-full mx-auto"></div>
                                            <div class="h-1.5 w-8 bg-white/5 rounded-full mx-auto mt-1"></div>
                                        </div>
                                        <div class="bg-white/5 rounded-xl p-2 text-center">
                                            <div class="w-full aspect-square bg-white/10 rounded-lg mb-1"></div>
                                            <div class="h-1.5 w-12 bg-white/10 rounded-full mx-auto"></div>
                                            <div class="h-1.5 w-8 bg-white/5 rounded-full mx-auto mt-1"></div>
                                        </div>
                                    </div>

                                    {{-- Bottom nav --}}
                                    <div class="flex items-center justify-around mt-3 pt-3 border-t border-white/5">
                                        <div class="flex flex-col items-center gap-0.5">
                                            <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                            <span class="text-[6px] text-emerald-400 font-semibold">Home</span>
                                        </div>
                                        <div class="flex flex-col items-center gap-0.5">
                                            <svg class="w-4 h-4 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                            <span class="text-[6px] text-white/40 font-semibold">Shop</span>
                                        </div>
                                        <div class="flex flex-col items-center gap-0.5">
                                            <svg class="w-4 h-4 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                            <span class="text-[6px] text-white/40 font-semibold">Wishlist</span>
                                        </div>
                                        <div class="flex flex-col items-center gap-0.5">
                                            <svg class="w-4 h-4 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                            <span class="text-[6px] text-white/40 font-semibold">Profile</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- Floating badge --}}
                        <div class="absolute -top-3 -right-3 w-12 h-12 rounded-full bg-gradient-to-br from-yellow-400 to-orange-500 flex items-center justify-center shadow-lg animate-bounce-gentle">
                            <span class="text-[8px] font-bold text-white text-center leading-tight">NEW</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ========== NEWSLETTER ========== --}}
<section class="relative overflow-hidden py-20 md:py-28">
    <div class="absolute inset-0 bg-gradient-to-br from-premium-dark via-slate-800 to-emerald-950"></div>
    <div class="absolute inset-0 bg-grid opacity-[0.15]"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-emerald-500/10 rounded-full blur-3xl"></div>

    <div class="relative max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="reveal">
            <span class="inline-flex items-center gap-1.5 text-xs font-semibold tracking-widest uppercase text-emerald-400 bg-emerald-500/10 px-4 py-1.5 rounded-full mb-6">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                Newsletter
            </span>
            <h2 class="text-3xl md:text-5xl font-bold text-white mb-4">Stay in the Loop</h2>
            <p class="text-slate-400 mb-8 max-w-lg mx-auto">Get exclusive deals, new arrivals, and early access drops delivered to your inbox.</p>

            <form action="{{ route('newsletter.subscribe') }}" method="POST" class="max-w-md mx-auto flex gap-3">
                @csrf
                <div class="flex-1">
                    <input type="email" name="email" placeholder="Enter your email" required class="w-full px-5 py-3.5 bg-white/10 border border-white/10 rounded-2xl text-white placeholder-slate-500 outline-none focus:border-emerald-400/50 focus:ring-2 focus:ring-emerald-400/20 transition-all duration-200 text-sm">
                </div>
                <button type="submit" class="px-6 py-3.5 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 text-white font-semibold rounded-2xl transition-all duration-300 btn-premium shadow-glow text-sm shrink-0">
                    Subscribe
                </button>
            </form>
            <p class="text-xs text-slate-500 mt-4">No spam, ever. Unsubscribe anytime.</p>
        </div>
    </div>
</section>

{{-- ========== SCROLL REVEAL + SKELETON SCRIPT ========== --}}
<script>
(function() {
    const revealEls = document.querySelectorAll('.reveal');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, { threshold: 0.1 });
    revealEls.forEach(el => observer.observe(el));
})();
</script>
@endsection
