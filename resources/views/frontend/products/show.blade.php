@extends('layouts.app')

@section('title', $product->name . ' - ' . config('app.name', 'Ecommerce'))

@push('styles')
<style>
    .sticky-cart-bar { transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
    .sticky-cart-bar.hidden-bar { transform: translateY(100%); }
</style>
@endpush

@section('content')
{{-- Breadcrumb --}}
<section class="bg-gradient-to-r from-slate-50 via-white to-emerald-50/30 border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <nav class="flex items-center gap-2 text-sm text-slate-400 mb-2">
            <a href="{{ route('home') }}" class="hover:text-emerald-600 transition-colors">Home</a>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ route('products.index') }}" class="hover:text-emerald-600 transition-colors">Products</a>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-slate-700 font-medium">{{ $product->name }}</span>
        </nav>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Main Product Section --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12 mb-12">
        {{-- Image Gallery --}}
        <div class="space-y-4">
            <div class="relative rounded-2xl bg-gradient-to-br from-slate-50 to-slate-100 border border-slate-200 overflow-hidden aspect-square flex items-center justify-center">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover transition-all duration-500 hover:scale-105" id="mainImage">
                @else
                    <svg class="w-32 h-32 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                @endif
                @if($product->stock <= 0)
                    <div class="absolute top-4 left-4 px-3 py-1.5 bg-gradient-to-r from-rose-500 to-pink-500 text-white text-sm font-bold rounded-xl shadow-lg">Out of Stock</div>
                @endif
            </div>
        </div>

        {{-- Product Info --}}
        <div class="space-y-6">
            @if($product->category)
                <span class="inline-flex items-center text-xs font-semibold text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full">{{ $product->category->name }}</span>
            @endif

            <h1 class="text-2xl md:text-4xl font-extrabold text-slate-900 leading-tight">{{ $product->name }}</h1>

            {{-- Rating --}}
            <div class="flex items-center gap-3">
                <div class="flex items-center gap-0.5">
                    @for ($s = 1; $s <= 5; $s++)
                        <svg class="w-4 h-4 {{ $s <= round($avgRating ?? 0) ? 'text-yellow-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    @endfor
                </div>
                <span class="text-sm font-semibold text-slate-700">{{ $avgRating ? number_format($avgRating, 1) : 'No' }}</span>
                <span class="text-sm text-slate-400">({{ $reviewCount }} reviews)</span>
            </div>

            {{-- Price --}}
            <div class="flex items-baseline gap-3">
                <span class="text-3xl md:text-4xl font-extrabold text-slate-900">${{ number_format($product->price, 2) }}</span>
                @if($product->compare_price && $product->compare_price > $product->price)
                    <span class="text-lg text-slate-400 line-through">${{ number_format($product->compare_price, 2) }}</span>
                    <span class="px-2.5 py-1 text-xs font-bold text-white bg-gradient-to-r from-rose-500 to-pink-500 rounded-lg">-{{ $product->discount_percent }}%</span>
                @endif
            </div>
            <p class="text-xs text-slate-400">+ Free Shipping</p>

            {{-- Stock --}}
            <div class="flex items-center gap-2">
                @if($product->stock > 0)
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span class="text-sm font-medium text-emerald-600">{{ $product->stock }} in stock</span>
                @else
                    <span class="w-2 h-2 rounded-full bg-red-500"></span>
                    <span class="text-sm font-medium text-red-500">Out of stock</span>
                @endif
            </div>

            {{-- Description --}}
            <p class="text-slate-600 leading-relaxed">{{ $product->description ?? 'No description available.' }}</p>

            {{-- Actions --}}
            <div class="flex flex-wrap gap-3 pt-2">
                @if($product->stock > 0)
                    @auth
                        <form action="{{ route('cart.store') }}" method="POST" class="flex-1 min-w-[200px]">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="w-full flex items-center justify-center gap-2 px-8 py-3.5 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 text-white font-semibold rounded-2xl transition-all duration-200 btn-premium shadow-glow active:scale-95 cursor-pointer">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/>
                                </svg>
                                Add to Cart
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="flex-1 min-w-[200px] flex items-center justify-center gap-2 px-8 py-3.5 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 text-white font-semibold rounded-2xl transition-all duration-200 btn-premium shadow-glow active:scale-95">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/>
                            </svg>
                            Login to Buy
                        </a>
                    @endauth
                @endif

                @auth
                    @php
                        $inWishlist = \App\Models\Wishlist::where('user_id', auth()->id())->where('product_id', $product->id)->exists();
                    @endphp
                    @if($inWishlist)
                        <span class="inline-flex items-center gap-2 px-5 py-3.5 text-sm font-semibold text-rose-600 bg-rose-50 rounded-2xl border border-rose-200">
                            <svg class="w-5 h-5" fill="currentColor" stroke="none" viewBox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                            Wishlisted
                        </span>
                    @else
                        <form action="{{ route('wishlist.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button type="submit" class="inline-flex items-center gap-2 px-5 py-3.5 text-sm font-semibold text-slate-600 bg-slate-50 hover:bg-rose-50 hover:text-rose-600 border border-slate-200 hover:border-rose-200 rounded-2xl transition-all duration-200 active:scale-95 cursor-pointer">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                Add to Wishlist
                            </button>
                        </form>
                    @endif
                @endauth
            </div>
        </div>
    </div>

    {{-- Reviews Section --}}
    <div class="mb-12">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl md:text-2xl font-bold text-slate-900">Customer Reviews</h2>
            <span class="text-sm text-slate-400">{{ $reviewCount }} reviews</span>
        </div>

        @if($product->approvedReviews->isEmpty())
            <div class="glass-card rounded-2xl p-10 text-center border-slate-200/50">
                <svg class="w-12 h-12 mx-auto text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
                <p class="text-sm text-slate-400">No reviews yet. Be the first to review!</p>
            </div>
        @else
            <div class="space-y-4">
                @foreach($product->approvedReviews as $review)
                    <div class="glass-card rounded-2xl p-5 border-slate-200/50">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center shrink-0">
                                <span class="text-sm font-bold text-white">{{ substr($review->user->name ?? 'A', 0, 1) }}</span>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="font-semibold text-slate-800">{{ $review->user->name ?? 'Anonymous' }}</span>
                                    <span class="text-xs text-slate-400">{{ $review->created_at->diffForHumans() }}</span>
                                </div>
                                <div class="flex items-center gap-0.5 mb-2">
                                    @for ($s = 1; $s <= 5; $s++)
                                        <svg class="w-3.5 h-3.5 {{ $s <= ($review->rating ?? 0) ? 'text-yellow-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    @endfor
                                </div>
                                <p class="text-sm text-slate-600">{{ $review->comment }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Related Products --}}
    @if($relatedProducts->isNotEmpty())
        <div>
            <h2 class="text-xl md:text-2xl font-bold text-slate-900 mb-6">Related Products</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($relatedProducts as $related)
                <a href="{{ route('products.show', $related->slug) }}" class="group">
                    <div class="rounded-xl bg-white border border-slate-100 shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden">
                        <div class="aspect-square bg-slate-50 flex items-center justify-center p-4">
                            @if($related->image)
                                <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            @else
                                <svg class="w-12 h-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            @endif
                        </div>
                        <div class="p-3">
                            <p class="text-xs font-semibold text-slate-800 line-clamp-1 group-hover:text-emerald-600 transition-colors">{{ $related->name }}</p>
                            <p class="text-sm font-bold text-slate-900 mt-1">${{ number_format($related->price, 2) }}</p>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
