@extends('layouts.app')

@section('title', 'My Wishlist - ' . config('app.name', 'Ecommerce'))

@section('content')
<section class="bg-gradient-to-r from-slate-50 via-white to-emerald-50/30 border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <nav class="flex items-center gap-2 text-sm text-slate-400 mb-2">
            <a href="{{ route('home') }}" class="hover:text-emerald-600 transition-colors">Home</a>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-slate-700 font-medium">Wishlist</span>
        </nav>
        <h1 class="text-2xl md:text-3xl font-bold text-slate-900">My Wishlist</h1>
        <p class="text-sm text-slate-500 mt-1">{{ $wishlistItems->count() }} saved item(s)</p>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    @if($wishlistItems->isEmpty())
        <div class="glass-card rounded-2xl p-12 shadow-soft border-slate-200/50 text-center">
            <svg class="w-16 h-16 mx-auto text-slate-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
            </svg>
            <h5 class="text-lg font-semibold text-slate-700 mb-2">Your wishlist is empty</h5>
            <p class="text-sm text-slate-400 mb-6">Save your favorite products for later!</p>
            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 px-6 py-2.5 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 text-white text-sm font-semibold rounded-xl transition-all duration-200 btn-premium shadow-glow">
                Explore Products
            </a>
        </div>
    @else
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($wishlistItems as $item)
            @php $product = $item->product; @endphp
            <div class="group relative rounded-xl md:rounded-2xl bg-white border border-slate-100 shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden h-full flex flex-col">
                <div class="relative bg-slate-50 pt-3 px-3 pb-1 overflow-hidden">
                    <div class="aspect-square flex items-center justify-center overflow-hidden rounded-lg">
                        @if($product && $product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover transition-all duration-500 ease-out group-hover:scale-110" loading="lazy">
                        @else
                            <svg class="w-16 h-16 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        @endif
                    </div>

                    {{-- Remove button --}}
                    <form action="{{ route('wishlist.destroy', $item->id) }}" method="POST" class="absolute top-2 right-2">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-7 h-7 rounded-full bg-white/90 backdrop-blur-sm flex items-center justify-center text-slate-400 hover:text-red-500 hover:bg-red-50 transition-all duration-200 shadow-sm cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </form>
                </div>

                <div class="p-3 md:p-4 flex flex-col flex-1 gap-1.5 md:gap-2">
                    @if($product && $product->category)
                        <span class="text-[10px] font-medium text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full w-fit">{{ $product->category->name }}</span>
                    @endif
                    <h6 class="text-xs md:text-sm font-semibold text-slate-800 leading-snug line-clamp-2">
                        {{ $product->name ?? 'Unavailable' }}
                    </h6>

                    <div class="flex items-center justify-between pt-2 md:pt-3 border-t border-slate-50 mt-auto">
                        <span class="text-sm md:text-base font-bold text-slate-900">${{ number_format($product->price ?? 0, 2) }}</span>

                        @if($product && $product->stock > 0)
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
                            @endif
                        @else
                            <span class="text-[10px] font-medium text-red-500">Out of stock</span>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
