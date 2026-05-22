@extends('layouts.app')

@section('title', 'Products - ' . config('app.name', 'Ecommerce'))

@push('styles')
<style>
    .product-card-hover { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
    .product-card-hover:hover { transform: translateY(-4px); box-shadow: 0 12px 40px rgba(0, 0, 0, 0.08), 0 4px 12px rgba(0, 0, 0, 0.04); }
    .scrollbar-hide::-webkit-scrollbar { display: none; }
    .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    .category-pill { transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); }
    .category-pill.active { background: linear-gradient(135deg, #10b981, #059669); color: white; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3); }
    .filter-drawer { transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
    .filter-drawer.open { transform: translateX(0); }
</style>
@endphp

@section('content')
{{-- Breadcrumb + Header --}}
<section class="bg-gradient-to-r from-slate-50 via-white to-emerald-50/30 border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <nav class="flex items-center gap-2 text-sm text-slate-400 mb-2">
            <a href="{{ route('home') }}" class="hover:text-emerald-600 transition-colors">Home</a>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-slate-700 font-medium">Products</span>
        </nav>
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-slate-900">All Products</h1>
                <p class="text-sm text-slate-500 mt-1">Discover our curated collection</p>
            </div>
            {{-- Mobile Filter Toggle --}}
            <button id="mobileFilterToggle" class="lg:hidden flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-slate-600 bg-slate-50 border border-slate-200 rounded-xl hover:bg-slate-100 transition-all cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                Filters
                @if(request('search') || request('category'))
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                @endif
            </button>
        </div>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- ===== BLINKIT/ZEPTO STYLE CATEGORY PILLS ===== --}}
    @if($categories->isNotEmpty())
    <div class="mb-8 -mx-4 px-4 overflow-x-auto scrollbar-hide">
        <div class="flex gap-2 pb-2 min-w-max">
            <a href="{{ route('products.index') }}"
               class="category-pill inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-sm font-medium border border-slate-200 {{ !request('category') ? 'active' : 'bg-white text-slate-600 hover:bg-slate-50 hover:border-slate-300' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/></svg>
                All
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('products.index', array_merge(request()->except('category', 'page'), ['category' => $cat->id])) }}"
                   class="category-pill inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-sm font-medium border border-slate-200 whitespace-nowrap {{ request('category') == $cat->id ? 'active' : 'bg-white text-slate-600 hover:bg-slate-50 hover:border-slate-300' }}">
                    {{ $cat->name }}
                    <span class="text-xs opacity-60">({{ $cat->products_count }})</span>
                </a>
            @endforeach
        </div>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        {{-- ===== SIDEBAR FILTERS (Desktop) ===== --}}
        <div class="hidden lg:block lg:col-span-1">
            <div class="glass-card rounded-2xl p-6 shadow-soft border-slate-200/50 sticky top-24">
                <div class="flex items-center gap-2 mb-5">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    <h5 class="font-semibold text-slate-900">Filters</h5>
                </div>

                <form method="GET" action="{{ route('products.index') }}" class="space-y-5">
                    <div>
                        <label for="search" class="block text-sm font-medium text-slate-600 mb-1.5">Search</label>
                        <div class="relative">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <input type="text" name="search" id="search" value="{{ request('search') }}"
                                class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-200 bg-white/50 text-sm text-slate-900 placeholder-slate-400 outline-none transition-all duration-200 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20"
                                placeholder="Product name...">
                        </div>
                    </div>

                    <div>
                        <label for="category" class="block text-sm font-medium text-slate-600 mb-1.5">Category</label>
                        <select name="category" id="category"
                            class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-white/50 text-sm text-slate-900 outline-none transition-all duration-200 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }} ({{ $cat->products_count }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-2 pt-1">
                        <button type="submit" class="w-full py-2.5 px-4 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 text-white text-sm font-semibold rounded-xl transition-all duration-200 btn-premium shadow-glow cursor-pointer">
                            Apply Filters
                        </button>
                        @if(request('search') || request('category'))
                            <a href="{{ route('products.index') }}" class="block w-full py-2.5 px-4 text-sm font-medium text-slate-600 bg-slate-50 hover:bg-slate-100 rounded-xl text-center transition-all duration-200">Clear Filters</a>
                        @endif
                    </div>
                </form>

                @if(request('search') || request('category'))
                <div class="mt-5 pt-5 border-t border-slate-100">
                    <h6 class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-3">Active Filters</h6>
                    <div class="flex flex-wrap gap-2">
                        @if(request('search'))
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-medium text-emerald-700 bg-emerald-50 rounded-lg">
                                Search: {{ request('search') }}
                                <a href="{{ route('products.index', ['category' => request('category')]) }}" class="text-emerald-400 hover:text-emerald-600">&times;</a>
                            </span>
                        @endif
                        @if(request('category'))
                            @php $activeCategory = $categories->firstWhere('id', request('category')); @endphp
                            @if($activeCategory)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-medium text-emerald-700 bg-emerald-50 rounded-lg">
                                    {{ $activeCategory->name }}
                                    <a href="{{ route('products.index', ['search' => request('search')]) }}" class="text-emerald-400 hover:text-emerald-600">&times;</a>
                                </span>
                            @endif
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- ===== MOBILE FILTER DRAWER ===== --}}
        <div id="mobileFilterDrawer" class="fixed inset-0 z-[60] hidden lg:hidden">
            <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" id="filterDrawerOverlay"></div>
            <div class="absolute left-0 top-0 bottom-0 w-80 max-w-[85vw] bg-white shadow-2xl filter-drawer open overflow-y-auto">
                <div class="flex items-center justify-between p-4 border-b border-slate-100">
                    <h5 class="font-semibold text-slate-900">Filters</h5>
                    <button id="closeFilterDrawer" class="p-2 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-50 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="p-4">
                    <form method="GET" action="{{ route('products.index') }}" class="space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-slate-600 mb-1.5">Search</label>
                            <div class="relative">
                                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                <input type="text" name="search" value="{{ request('search') }}"
                                    class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-200 bg-white/50 text-sm text-slate-900 placeholder-slate-400 outline-none transition-all focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20"
                                    placeholder="Product name...">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-600 mb-1.5">Category</label>
                            <select name="category"
                                class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-white/50 text-sm text-slate-900 outline-none transition-all focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20">
                                <option value="">All Categories</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="w-full py-2.5 px-4 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 text-white text-sm font-semibold rounded-xl transition-all btn-premium shadow-glow cursor-pointer">Apply Filters</button>
                        @if(request('search') || request('category'))
                            <a href="{{ route('products.index') }}" class="block w-full py-2.5 px-4 text-sm font-medium text-slate-600 bg-slate-50 hover:bg-slate-100 rounded-xl text-center transition-all">Clear Filters</a>
                        @endif
                    </form>
                </div>
            </div>
        </div>

        {{-- ===== PRODUCT GRID ===== --}}
        <div class="lg:col-span-3">
            <div class="flex items-center justify-between mb-6">
                <p class="text-sm text-slate-500">
                    @if($products->total() > 0)
                        Showing {{ $products->firstItem() }}&ndash;{{ $products->lastItem() }} of {{ $products->total() }} products
                    @endif
                </p>
            </div>

            @if($products->isEmpty())
                <div class="glass-card rounded-2xl p-12 shadow-soft border-slate-200/50 text-center">
                    <svg class="w-16 h-16 mx-auto text-slate-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <h5 class="text-lg font-semibold text-slate-700 mb-1">No products found</h5>
                    <p class="text-sm text-slate-400 mb-5">Try adjusting your search or filters.</p>
                    <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 text-white text-sm font-semibold rounded-xl transition-all duration-200 btn-premium shadow-glow">
                        View All Products
                    </a>
                </div>
            @else
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3 md:gap-4">
                    @foreach($products as $product)
                    @php
                        $discountPercent = round((1 - $product->price / ($product->price * 1.25)) * 100);
                    @endphp
                    <div class="group product-card-hover relative rounded-xl md:rounded-2xl bg-white border border-slate-100 shadow-sm overflow-hidden h-full flex flex-col">
                        {{-- Image --}}
                        <a href="{{ route('products.show', $product->slug) }}" class="relative bg-slate-50 pt-3 px-3 pb-1 overflow-hidden block">
                            <div class="aspect-square flex items-center justify-center overflow-hidden rounded-lg">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover transition-all duration-500 ease-out group-hover:scale-110" loading="lazy">
                                @else
                                    <svg class="w-16 h-16 md:w-20 md:h-20 text-slate-300 transition-transform duration-500 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                @endif
                            </div>
                            @if($product->stock <= 0)
                                <span class="absolute top-2 left-2 px-2 py-0.5 text-[10px] font-bold text-white bg-gradient-to-r from-rose-500 to-pink-500 rounded-lg">Out of Stock</span>
                            @elseif($discountPercent > 0)
                                <span class="absolute top-2 left-2 px-2 py-0.5 text-[10px] font-bold text-white bg-gradient-to-r from-rose-500 to-pink-500 rounded-lg shadow-lg shadow-rose-500/20">-{{ $discountPercent }}%</span>
                            @endif
                        </a>

                        {{-- Content --}}
                        <div class="p-3 md:p-4 flex flex-col flex-1 gap-1.5 md:gap-2">
                            @if($product->category)
                                <span class="text-[10px] font-medium text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full w-fit">{{ $product->category->name }}</span>
                            @endif
                            <a href="{{ route('products.show', $product->slug) }}">
                                <h6 class="text-xs md:text-sm font-semibold text-slate-800 leading-snug line-clamp-2 group-hover:text-emerald-600 transition-colors">{{ $product->name }}</h6>
                            </a>

                            <div class="flex items-center justify-between pt-2 md:pt-3 border-t border-slate-50 mt-auto">
                                <span class="text-sm md:text-base font-bold text-slate-900">${{ number_format($product->price, 2) }}</span>

                                @if($product->stock > 0)
                                    @auth
                                        <form action="{{ route('cart.store') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" class="w-8 h-8 md:w-9 md:h-9 rounded-xl bg-emerald-50 hover:bg-emerald-500 flex items-center justify-center text-emerald-600 hover:text-white transition-all duration-200 shadow-sm hover:shadow-emerald-500/20 active:scale-95 cursor-pointer">
                                                <svg class="w-3.5 h-3.5 md:w-4 md:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('login') }}" class="w-8 h-8 md:w-9 md:h-9 rounded-xl bg-emerald-50 hover:bg-emerald-500 flex items-center justify-center text-emerald-600 hover:text-white transition-all duration-200 shadow-sm hover:shadow-emerald-500/20 active:scale-95">
                                            <svg class="w-3.5 h-3.5 md:w-4 md:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                            </svg>
                                        </a>
                                    @endauth
                                @else
                                    <span class="w-8 h-8 md:w-9 md:h-9 rounded-xl bg-slate-100 flex items-center justify-center text-slate-400 cursor-not-allowed">
                                        <svg class="w-3.5 h-3.5 md:w-4 md:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="mt-8">{{ $products->links() }}</div>
            @endif
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var toggle = document.getElementById('mobileFilterToggle');
        var drawer = document.getElementById('mobileFilterDrawer');
        var overlay = document.getElementById('filterDrawerOverlay');
        var closeBtn = document.getElementById('closeFilterDrawer');

        if (toggle && drawer) {
            toggle.addEventListener('click', function() { drawer.classList.remove('hidden'); });
            if (overlay) overlay.addEventListener('click', function() { drawer.classList.add('hidden'); });
            if (closeBtn) closeBtn.addEventListener('click', function() { drawer.classList.add('hidden'); });
        }
    });
</script>
@endsection
