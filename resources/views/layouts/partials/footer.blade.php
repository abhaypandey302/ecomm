<footer class="bg-premium-dark relative overflow-hidden">
    <div class="absolute inset-0 bg-grid opacity-20"></div>
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-emerald-500/5 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-1/4 w-80 h-80 bg-yellow-500/5 rounded-full blur-3xl"></div>

    {{-- Back to top --}}
    <button onclick="window.scrollTo({top:0,behavior:'smooth'})" class="absolute -top-5 left-1/2 -translate-x-1/2 w-10 h-10 rounded-full bg-emerald-500 hover:bg-emerald-400 text-white flex items-center justify-center shadow-lg shadow-emerald-500/20 transition-all duration-300 hover:-translate-y-1 z-10">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
    </button>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Main Footer Grid --}}
        <div class="grid grid-cols-2 lg:grid-cols-6 gap-8 lg:gap-12 pt-16 pb-12">

            {{-- Brand + Newsletter Column (spans 2 cols) --}}
            <div class="col-span-2 lg:col-span-2">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 mb-4">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center shadow-glow">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    </div>
                    <span class="text-lg font-bold text-white">{{ config('app.name', 'Ecommerce') }}</span>
                </a>
                <p class="text-sm text-slate-400 leading-relaxed mb-6 max-w-sm">Your one-stop shop for everything you need. Quality products, great prices, fast delivery to your doorstep.</p>

                {{-- Mini Newsletter --}}
                <div class="mb-6">
                    <h6 class="text-xs font-semibold uppercase tracking-wider text-slate-300 mb-3">Get 10% off your first order</h6>
                    <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex gap-2">
                        @csrf
                        <input type="email" name="email" placeholder="Enter your email" required class="flex-1 min-w-0 px-4 py-2.5 bg-white/5 border border-white/10 rounded-xl text-sm text-white placeholder-slate-500 outline-none focus:border-emerald-400/50 focus:ring-1 focus:ring-emerald-400/30 transition-all">
                        <button type="submit" class="px-4 py-2.5 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 text-white text-sm font-semibold rounded-xl transition-all duration-200 shrink-0">
                            Subscribe
                        </button>
                    </form>
                </div>

                {{-- Social Icons --}}
                <div class="flex gap-2.5">
                    <a href="#" class="w-9 h-9 rounded-xl bg-white/5 hover:bg-emerald-500/20 flex items-center justify-center text-slate-400 hover:text-emerald-400 hover:scale-110 hover:shadow-lg hover:shadow-emerald-500/10 transition-all duration-200" aria-label="Facebook">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/></svg>
                    </a>
                    <a href="#" class="w-9 h-9 rounded-xl bg-white/5 hover:bg-emerald-500/20 flex items-center justify-center text-slate-400 hover:text-emerald-400 hover:scale-110 hover:shadow-lg hover:shadow-emerald-500/10 transition-all duration-200" aria-label="Twitter">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84"/></svg>
                    </a>
                    <a href="#" class="w-9 h-9 rounded-xl bg-white/5 hover:bg-emerald-500/20 flex items-center justify-center text-slate-400 hover:text-emerald-400 hover:scale-110 hover:shadow-lg hover:shadow-emerald-500/10 transition-all duration-200" aria-label="Instagram">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 016.11 2.525c.636-.247 1.363-.416 2.427-.465C8.83 2.013 9.165 2 11.992 2h.323zm0 2c-2.41 0-2.694.01-3.654.056-.88.044-1.359.184-1.677.306a2.7 2.7 0 00-1.014.656 2.7 2.7 0 00-.656 1.014c-.122.318-.262.797-.306 1.677-.047.987-.057 1.288-.057 3.795 0 2.506.01 2.808.057 3.795.044.88.184 1.359.306 1.676a2.7 2.7 0 00.656 1.015 2.7 2.7 0 001.014.656c.318.122.797.262 1.677.306.987.047 1.288.057 3.795.057 2.506 0 2.808-.01 3.795-.057.88-.044 1.359-.184 1.676-.306a2.7 2.7 0 001.015-.656 2.7 2.7 0 00.656-1.014c.122-.318.262-.797.306-1.677.047-.987.057-1.288.057-3.795 0-2.506-.01-2.808-.057-3.795-.044-.88-.184-1.359-.306-1.676a2.7 2.7 0 00-.656-1.015 2.7 2.7 0 00-1.014-.656c-.318-.122-.797-.262-1.676-.306C15.554 2.01 15.234 2 12.315 2zm0 5.22a4.77 4.77 0 00-4.78 4.78 4.77 4.77 0 004.78 4.78 4.77 4.77 0 004.78-4.78 4.77 4.77 0 00-4.78-4.78zm0 7.56a2.78 2.78 0 110-5.56 2.78 2.78 0 010 5.56zm4.882-7.308a1.115 1.115 0 10-2.23 0 1.115 1.115 0 002.23 0z"/></svg>
                    </a>
                    <a href="#" class="w-9 h-9 rounded-xl bg-white/5 hover:bg-emerald-500/20 flex items-center justify-center text-slate-400 hover:text-emerald-400 hover:scale-110 hover:shadow-lg hover:shadow-emerald-500/10 transition-all duration-200" aria-label="YouTube">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0C.488 3.45.029 5.804 0 12c.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0C23.512 20.55 23.971 18.196 24 12c-.029-6.185-.484-8.549-4.385-8.816zM9 16V8l8 4-8 4z"/></svg>
                    </a>
                    <a href="#" class="w-9 h-9 rounded-xl bg-white/5 hover:bg-emerald-500/20 flex items-center justify-center text-slate-400 hover:text-emerald-400 hover:scale-110 hover:shadow-lg hover:shadow-emerald-500/10 transition-all duration-200" aria-label="LinkedIn">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                    </a>
                </div>
            </div>

            {{-- Shop --}}
            <div>
                <h6 class="text-sm font-semibold text-white mb-4 relative inline-block">
                    Shop
                    <span class="absolute -bottom-1 left-0 w-8 h-0.5 bg-gradient-to-r from-emerald-500 to-emerald-400 rounded-full"></span>
                </h6>
                <ul class="space-y-3 mt-6">
                    <li><a href="{{ route('products.index') }}" class="text-sm text-slate-400 hover:text-emerald-400 hover:translate-x-1 inline-block transition-all duration-200">Products</a></li>
                    <li><a href="{{ route('categories.index') }}" class="text-sm text-slate-400 hover:text-emerald-400 hover:translate-x-1 inline-block transition-all duration-200">Categories</a></li>
                    <li><a href="{{ route('products.index') }}" class="text-sm text-slate-400 hover:text-emerald-400 hover:translate-x-1 inline-block transition-all duration-200">New Arrivals</a></li>
                    <li><a href="{{ route('products.index') }}" class="text-sm text-slate-400 hover:text-emerald-400 hover:translate-x-1 inline-block transition-all duration-200">Best Sellers</a></li>
                    <li><a href="{{ route('products.index') }}" class="text-sm text-slate-400 hover:text-emerald-400 hover:translate-x-1 inline-block transition-all duration-200">Sale</a></li>
                </ul>
            </div>

            {{-- Support --}}
            <div>
                <h6 class="text-sm font-semibold text-white mb-4 relative inline-block">
                    Support
                    <span class="absolute -bottom-1 left-0 w-8 h-0.5 bg-gradient-to-r from-emerald-500 to-emerald-400 rounded-full"></span>
                </h6>
                <ul class="space-y-3 mt-6">
                    <li><a href="{{ route('contact') }}" class="text-sm text-slate-400 hover:text-emerald-400 hover:translate-x-1 inline-block transition-all duration-200">Help Center</a></li>
                    <li><a href="#" class="text-sm text-slate-400 hover:text-emerald-400 hover:translate-x-1 inline-block transition-all duration-200">Returns</a></li>
                    <li><a href="#" class="text-sm text-slate-400 hover:text-emerald-400 hover:translate-x-1 inline-block transition-all duration-200">Shipping Info</a></li>
                    <li><a href="#" class="text-sm text-slate-400 hover:text-emerald-400 hover:translate-x-1 inline-block transition-all duration-200">FAQs</a></li>
                    <li><a href="#" class="text-sm text-slate-400 hover:text-emerald-400 hover:translate-x-1 inline-block transition-all duration-200">Track Order</a></li>
                </ul>
            </div>

            {{-- Company --}}
            <div>
                <h6 class="text-sm font-semibold text-white mb-4 relative inline-block">
                    Company
                    <span class="absolute -bottom-1 left-0 w-8 h-0.5 bg-gradient-to-r from-emerald-500 to-emerald-400 rounded-full"></span>
                </h6>
                <ul class="space-y-3 mt-6">
                    <li><a href="{{ route('about') }}" class="text-sm text-slate-400 hover:text-emerald-400 hover:translate-x-1 inline-block transition-all duration-200">About Us</a></li>
                    <li><a href="{{ route('contact') }}" class="text-sm text-slate-400 hover:text-emerald-400 hover:translate-x-1 inline-block transition-all duration-200">Contact</a></li>
                    <li><a href="#" class="text-sm text-slate-400 hover:text-emerald-400 hover:translate-x-1 inline-block transition-all duration-200">Careers</a></li>
                    <li><a href="#" class="text-sm text-slate-400 hover:text-emerald-400 hover:translate-x-1 inline-block transition-all duration-200">Privacy Policy</a></li>
                    <li><a href="#" class="text-sm text-slate-400 hover:text-emerald-400 hover:translate-x-1 inline-block transition-all duration-200">Terms of Service</a></li>
                </ul>
            </div>

            {{-- Contact + App Download --}}
            <div>
                <h6 class="text-sm font-semibold text-white mb-4 relative inline-block">
                    Get in Touch
                    <span class="absolute -bottom-1 left-0 w-8 h-0.5 bg-gradient-to-r from-emerald-500 to-emerald-400 rounded-full"></span>
                </h6>
                <ul class="space-y-3 mt-6">
                    <li class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-emerald-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <a href="mailto:support@example.com" class="text-sm text-slate-400 hover:text-emerald-400 transition-colors">support@example.com</a>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-emerald-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <a href="tel:+1234567890" class="text-sm text-slate-400 hover:text-emerald-400 transition-colors">+1 (234) 567-890</a>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-emerald-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span class="text-sm text-slate-400">123 Commerce St, NY 10001</span>
                    </li>
                </ul>

                {{-- App Download --}}
                <div class="mt-6 pt-6 border-t border-white/5">
                    <h6 class="text-xs font-semibold uppercase tracking-wider text-slate-300 mb-3">Download App</h6>
                    <div class="flex flex-col gap-2">
                        <a href="#" class="inline-flex items-center gap-2.5 px-4 py-2.5 bg-white/5 hover:bg-white/10 rounded-xl border border-white/5 hover:border-emerald-500/30 transition-all duration-200 group">
                            <svg class="w-5 h-5 text-slate-400 group-hover:text-white transition-colors" fill="currentColor" viewBox="0 0 24 24"><path d="M17.05 20.28c-.98.95-2.05.8-3.08.35-1.09-.46-2.09-.48-3.24 0-1.44.62-2.2.44-3.06-.35C2.79 15.25 3.51 7.59 9.05 7.31c1.35.07 2.29.74 3.08.8 1.18-.24 2.31-.93 3.57-.84 1.51.12 2.65.72 3.4 1.8-3.12 1.87-2.38 5.98.48 7.13-.57 1.5-1.31 2.99-2.54 4.09zM12.03 7.25c-.15-2.23 1.66-4.07 3.74-4.25.29 2.58-2.34 4.5-3.74 4.25z"/></svg>
                            <div class="text-left">
                                <span class="text-[9px] text-slate-500 group-hover:text-slate-300 block leading-tight">Download on the</span>
                                <span class="text-xs font-semibold text-slate-300 group-hover:text-white">App Store</span>
                            </div>
                        </a>
                        <a href="#" class="inline-flex items-center gap-2.5 px-4 py-2.5 bg-white/5 hover:bg-white/10 rounded-xl border border-white/5 hover:border-emerald-500/30 transition-all duration-200 group">
                            <svg class="w-5 h-5 text-slate-400 group-hover:text-white transition-colors" fill="currentColor" viewBox="0 0 24 24"><path d="M3.609 1.814L13.792 12 3.61 22.186a.996.996 0 01-.61-.92V2.734a1 1 0 01.609-.92zm10.89 10.893l2.302 2.302-10.937 6.333 8.635-8.635zm3.199-3.199l2.807 1.626a1 1 0 010 1.732l-2.807 1.626L15.206 12l2.492-2.492zM5.864 2.658L16.8 8.99l-2.302 2.302-8.634-8.634z"/></svg>
                            <div class="text-left">
                                <span class="text-[9px] text-slate-500 group-hover:text-slate-300 block leading-tight">Get it on</span>
                                <span class="text-xs font-semibold text-slate-300 group-hover:text-white">Google Play</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bottom Bar --}}
        <div class="border-t border-white/5 py-6 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-xs text-slate-500">&copy; {{ date('Y') }} {{ config('app.name', 'Ecommerce') }}. All rights reserved.</p>
            <div class="flex items-center gap-4">
                <span class="text-[11px] text-slate-500">We Accept:</span>
                <div class="flex items-center gap-2">
                    <span class="px-2 py-1 text-[10px] font-bold text-slate-300 bg-white/5 rounded-md">Visa</span>
                    <span class="px-2 py-1 text-[10px] font-bold text-slate-300 bg-white/5 rounded-md">MC</span>
                    <span class="px-2 py-1 text-[10px] font-bold text-slate-300 bg-white/5 rounded-md">Amex</span>
                    <span class="px-2 py-1 text-[10px] font-bold text-slate-300 bg-white/5 rounded-md">PayPal</span>
                    <span class="px-2 py-1 text-[10px] font-bold text-slate-300 bg-white/5 rounded-md">Apple</span>
                </div>
            </div>
        </div>
    </div>
</footer>
