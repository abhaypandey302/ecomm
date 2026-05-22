<nav class="fixed top-0 left-0 right-0 z-50 glass-dark transition-all duration-300" id="navbar">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 md:h-20">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2 group shrink-0">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center shadow-glow group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>
                <span class="text-lg font-bold text-white hidden sm:block">{{ config('app.name', 'Ecommerce') }}</span>
            </a>

            {{-- Desktop Nav Links --}}
            <div class="hidden md:flex items-center gap-1">
                <a href="{{ route('home') }}" class="nav-link px-4 py-2 text-sm font-medium {{ request()->routeIs('home') ? 'text-emerald-400 active' : 'text-white/70 hover:text-white' }} rounded-lg transition-all duration-200">
                    Home
                </a>
                <a href="{{ route('products.index') }}" class="nav-link px-4 py-2 text-sm font-medium {{ request()->routeIs('products.*') ? 'text-emerald-400 active' : 'text-white/70 hover:text-white' }} rounded-lg transition-all duration-200">
                    Products
                </a>
                <a href="{{ route('about') }}" class="nav-link px-4 py-2 text-sm font-medium {{ request()->routeIs('about') ? 'text-emerald-400 active' : 'text-white/70 hover:text-white' }} rounded-lg transition-all duration-200">
                    About
                </a>
                <a href="{{ route('contact') }}" class="nav-link px-4 py-2 text-sm font-medium {{ request()->routeIs('contact') ? 'text-emerald-400 active' : 'text-white/70 hover:text-white' }} rounded-lg transition-all duration-200">
                    Contact
                </a>
            </div>

            {{-- Right Section: Search + Auth --}}
            <div class="flex items-center gap-2 sm:gap-3">

                {{-- Animated Search Bar --}}
                <div class="search-expand relative">
                    <form action="{{ route('products.index') }}" method="GET" class="relative">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-white/40 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input
                            type="text"
                            name="search"
                            placeholder="Search products..."
                            value="{{ request('search') }}"
                            class="w-full bg-white/10 border border-white/10 rounded-xl py-2 pl-10 pr-4 text-sm text-white placeholder-white/40 outline-none transition-all duration-300 focus:bg-white/15 focus:border-emerald-400/50 focus:ring-1 focus:ring-emerald-400/30"
                        >
                    </form>
                </div>

                @auth
                    @php
                        $cartCount = \App\Models\Cart::where('user_id', auth()->id())->sum('quantity');
                        $cartItems = \App\Models\Cart::where('user_id', auth()->id())->with('product')->take(3)->get();
                    @endphp

                    {{-- Cart Dropdown --}}
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" @click.outside="open = false" class="relative p-2.5 rounded-xl text-white/70 hover:text-white hover:bg-white/10 transition-all duration-200 group" aria-label="Cart">
                            <svg class="w-5 h-5 group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/>
                            </svg>
                            @if($cartCount > 0)
                                <span class="absolute -top-1 -right-1 w-5 h-5 bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-full flex items-center justify-center text-[10px] font-bold text-white shadow-lg shadow-emerald-500/25">{{ $cartCount > 99 ? '99+' : $cartCount }}</span>
                            @endif
                        </button>

                        <div x-show="open" x-cloak
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                             x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                             class="absolute right-0 mt-3 w-80 z-[100] glass-dark rounded-2xl shadow-2xl shadow-black/30 border border-white/10 overflow-hidden origin-top-right">
                            <div class="p-5">
                                <div class="flex items-center justify-between mb-4">
                                    <h6 class="text-sm font-semibold text-white">Shopping Cart</h6>
                                    @if($cartCount > 0)
                                        <span class="text-[11px] text-white/40 font-medium">{{ $cartCount }} item{{ $cartCount !== 1 ? 's' : '' }}</span>
                                    @endif
                                </div>
                                @if($cartItems->isEmpty())
                                    <div class="text-center py-8">
                                        <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-white/5 flex items-center justify-center">
                                            <svg class="w-8 h-8 text-white/20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/>
                                            </svg>
                                        </div>
                                        <p class="text-sm text-white/50 mb-1">Your cart is empty</p>
                                        <p class="text-xs text-white/30">Add items to get started</p>
                                    </div>
                                @else
                                    <div class="space-y-2 mb-4 max-h-64 overflow-y-auto scrollbar-hide">
                                        @php
                                            $subtotal = 0;
                                        @endphp
                                        @foreach($cartItems as $item)
                                        @php
                                            if ($item->product) {
                                                $subtotal += $item->product->price * $item->quantity;
                                            }
                                        @endphp
                                        <div class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-white/5 transition-all duration-200 group/item">
                                            @if($item->product && $item->product->image)
                                                <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-12 h-12 rounded-xl object-cover ring-1 ring-white/10 shrink-0">
                                            @else
                                                <div class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center ring-1 ring-white/5 shrink-0">
                                                    <svg class="w-5 h-5 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                    </svg>
                                                </div>
                                            @endif
                                            @if($item->product)
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-medium text-white truncate group-hover/item:text-emerald-400 transition-colors duration-200">{{ $item->product->name }}</p>
                                                <p class="text-xs text-white/50 mt-0.5">
                                                    <span class="font-medium text-white/70">{{ $item->quantity }}</span> &times; ${{ number_format($item->product->price, 2) }}
                                                </p>
                                            </div>
                                            <div class="text-right shrink-0">
                                                <p class="text-sm font-semibold text-white/90">${{ number_format($item->product->price * $item->quantity, 2) }}</p>
                                            </div>
                                            @endif
                                        </div>
                                        @endforeach
                                        @if($cartCount > 3)
                                        <div class="text-center pt-1">
                                            <p class="text-xs text-white/40">+{{ $cartCount - 3 }} more item{{ $cartCount - 3 !== 1 ? 's' : '' }}</p>
                                        </div>
                                        @endif
                                    </div>
                                    <div class="flex items-center justify-between py-2.5 px-3 rounded-xl bg-white/5 mb-3">
                                        <span class="text-sm text-white/60">Subtotal</span>
                                        <span class="text-sm font-bold text-white">${{ number_format($subtotal, 2) }}</span>
                                    </div>
                                @endif
                                <a href="{{ route('cart.index') }}" class="block w-full py-3 px-4 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 text-white text-sm font-semibold rounded-xl text-center transition-all duration-200 shadow-lg shadow-emerald-500/20 hover:shadow-emerald-500/30 hover:-translate-y-0.5 active:translate-y-0">
                                    <span>View Cart</span>
                                    @if($cartCount > 0)
                                        <span class="text-white/80">({{ $cartCount }} item{{ $cartCount !== 1 ? 's' : '' }})</span>
                                    @endif
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- User Dropdown --}}
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" @click.outside="open = false" class="flex items-center gap-2 p-2 rounded-xl text-white/70 hover:text-white hover:bg-white/10 transition-all duration-200 group">
                            <div class="w-7 h-7 rounded-full bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center group-hover:scale-110 transition-transform duration-200">
                                <span class="text-xs font-bold text-white">{{ substr(auth()->user()->name, 0, 1) }}</span>
                            </div>
                            <span class="text-sm font-medium hidden sm:block">{{ auth()->user()->name }}</span>
                            <svg class="w-3.5 h-3.5 transition-all duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div x-show="open" x-cloak
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                             x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                             class="absolute right-0 mt-2 w-48 z-[100] glass-dark rounded-2xl shadow-2xl shadow-black/30 border border-white/10 overflow-hidden origin-top-right">
                            <div class="py-2">
                                <div class="px-4 py-2 border-b border-white/5 mb-1">
                                    <p class="text-sm font-medium text-white truncate">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-white/40 truncate">{{ auth()->user()->email }}</p>
                                </div>
                                <a href="{{ route('orders.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-white/70 hover:text-white hover:bg-white/5 transition-colors mx-1.5 rounded-lg">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                    </svg>
                                    My Orders
                                </a>
                                <a href="{{ route('cart.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-white/70 hover:text-white hover:bg-white/5 transition-colors mx-1.5 rounded-lg">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/>
                                    </svg>
                                    My Cart
                                </a>
                                <hr class="border-white/5 my-1 mx-4">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2.5 text-sm text-white/70 hover:text-white hover:bg-white/5 transition-colors mx-1.5 rounded-lg">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                        </svg>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-white/70 hover:text-white transition-colors">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="px-5 py-2.5 text-sm font-semibold text-white bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 rounded-xl transition-all duration-200 btn-premium shadow-glow">
                        Register
                    </a>
                @endauth

                {{-- Mobile Menu Toggle --}}
                <button id="mobile-menu-btn" class="md:hidden p-2.5 rounded-xl text-white/70 hover:text-white hover:bg-white/10 transition-all duration-200" aria-label="Menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path id="menu-icon-open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path id="menu-icon-close" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" class="hidden"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div id="mobile-menu" class="md:hidden hidden pb-4 pt-2 border-t border-white/5">
            <div class="flex flex-col gap-1">
                <a href="{{ route('home') }}" class="px-4 py-3 text-sm font-medium rounded-xl {{ request()->routeIs('home') ? 'text-emerald-400 bg-white/5' : 'text-white/70 hover:text-white hover:bg-white/5' }} transition-all">
                    Home
                </a>
                <a href="{{ route('products.index') }}" class="px-4 py-3 text-sm font-medium rounded-xl {{ request()->routeIs('products.*') ? 'text-emerald-400 bg-white/5' : 'text-white/70 hover:text-white hover:bg-white/5' }} transition-all">
                    Products
                </a>
                <a href="{{ route('about') }}" class="px-4 py-3 text-sm font-medium rounded-xl {{ request()->routeIs('about') ? 'text-emerald-400 bg-white/5' : 'text-white/70 hover:text-white hover:bg-white/5' }} transition-all">
                    About
                </a>
                <a href="{{ route('contact') }}" class="px-4 py-3 text-sm font-medium rounded-xl {{ request()->routeIs('contact') ? 'text-emerald-400 bg-white/5' : 'text-white/70 hover:text-white hover:bg-white/5' }} transition-all">
                    Contact
                </a>
            </div>
        </div>
    </div>
</nav>

{{-- Spacer for fixed navbar --}}
<div class="h-16 md:h-20"></div>

<script>
    // Mobile menu toggle
    document.addEventListener('DOMContentLoaded', function() {
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');
        const iconOpen = document.getElementById('menu-icon-open');
        const iconClose = document.getElementById('menu-icon-close');

        if (btn && menu) {
            btn.addEventListener('click', function() {
                menu.classList.toggle('hidden');
                iconOpen.classList.toggle('hidden');
                iconClose.classList.toggle('hidden');
            });
        }
    });
</script>
