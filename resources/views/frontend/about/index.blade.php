@extends('layouts.app')

@section('title', 'About Us - ' . config('app.name', 'Ecommerce'))

@push('styles')
<style>
    .reveal { opacity: 0; transform: translateY(30px); transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1); }
    .reveal.visible { opacity: 1; transform: translateY(0); }
</style>
@endpush

@section('content')
{{-- Breadcrumb + Header --}}
<section class="bg-gradient-to-r from-slate-50 via-white to-emerald-50/30 border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <nav class="flex items-center gap-2 text-sm text-slate-400 mb-2">
            <a href="{{ route('home') }}" class="hover:text-emerald-600 transition-colors">Home</a>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-slate-700 font-medium">About Us</span>
        </nav>
        <h1 class="text-2xl md:text-3xl font-bold text-slate-900">About Us</h1>
        <p class="text-sm text-slate-500 mt-1">Learn about our story and mission</p>
    </div>
</section>

{{-- Our Story --}}
<section class="py-16 md:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div class="reveal">
                <span class="inline-flex items-center gap-1.5 text-xs font-semibold tracking-widest uppercase text-emerald-600 bg-emerald-50 px-4 py-1.5 rounded-full mb-4">
                    Our Story
                </span>
                <h2 class="text-3xl md:text-4xl font-bold text-slate-900 leading-tight mb-5">
                    We're on a Mission to<br>
                    <span class="text-gradient">Redefine Shopping</span>
                </h2>
                <p class="text-slate-500 leading-relaxed mb-4">
                    Welcome to {{ config('app.name', 'Ecommerce') }} — your trusted online shopping destination.
                    We started with a simple mission: make quality products accessible to everyone at affordable prices.
                </p>
                <p class="text-slate-500 leading-relaxed mb-6">
                    Over the years, we've grown into a platform that connects thousands of customers with their favorite brands and products.
                    Our commitment to quality, customer satisfaction, and seamless shopping experience drives everything we do.
                </p>
                <div class="flex items-center gap-3">
                    <div class="flex -space-x-2">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-emerald-400 to-emerald-600 border-2 border-white flex items-center justify-center text-xs font-bold text-white shadow-md">JD</div>
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 border-2 border-white flex items-center justify-center text-xs font-bold text-white shadow-md">SK</div>
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-yellow-400 to-orange-500 border-2 border-white flex items-center justify-center text-xs font-bold text-white shadow-md">AL</div>
                    </div>
                    <span class="text-sm text-slate-400">Founded by industry experts</span>
                </div>
            </div>
            <div class="reveal animate-delay-200 flex justify-center">
                <div class="relative">
                    <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/10 to-yellow-500/10 rounded-[2rem] blur-2xl"></div>
                    <div class="relative w-80 h-80 rounded-[2rem] bg-gradient-to-br from-emerald-100 via-white to-yellow-50 flex items-center justify-center shadow-soft">
                        <svg class="w-32 h-32 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="0.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Stats Banner --}}
<section class="py-16 bg-premium-dark relative overflow-hidden">
    <div class="absolute inset-0 bg-grid opacity-20"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div class="reveal">
                <div class="text-3xl md:text-4xl font-extrabold text-white mb-1">50K+</div>
                <div class="text-sm text-slate-400">Happy Customers</div>
            </div>
            <div class="reveal animate-delay-100">
                <div class="text-3xl md:text-4xl font-extrabold text-white mb-1">10K+</div>
                <div class="text-sm text-slate-400">Products</div>
            </div>
            <div class="reveal animate-delay-200">
                <div class="text-3xl md:text-4xl font-extrabold text-white mb-1">100K+</div>
                <div class="text-sm text-slate-400">Orders Delivered</div>
            </div>
            <div class="reveal animate-delay-300">
                <div class="text-3xl md:text-4xl font-extrabold text-white mb-1">4.9★</div>
                <div class="text-sm text-slate-400">Average Rating</div>
            </div>
        </div>
    </div>
</section>

{{-- Why Choose Us --}}
<section class="py-16 md:py-24 bg-gradient-to-b from-white to-emerald-50/20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 reveal">
            <span class="inline-flex items-center gap-1.5 text-xs font-semibold tracking-widest uppercase text-emerald-600 bg-emerald-50 px-4 py-1.5 rounded-full mb-3">
                Why Choose Us
            </span>
            <h2 class="text-2xl md:text-3xl font-bold text-slate-900">What Makes Us Different</h2>
            <p class="text-slate-500 mt-2 text-sm max-w-xl mx-auto">We go the extra mile to ensure every shopping experience is exceptional</p>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <div class="glass-card rounded-2xl p-6 md:p-8 shadow-soft border-slate-200/50 text-center reveal">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center mx-auto mb-4 shadow-glow">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h5 class="font-bold text-slate-900 mb-2">Lightning Fast</h5>
                <p class="text-sm text-slate-500">Express delivery in under 30 minutes. We bring the store to your doorstep.</p>
            </div>
            <div class="glass-card rounded-2xl p-6 md:p-8 shadow-soft border-slate-200/50 text-center reveal animate-delay-100">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center mx-auto mb-4 shadow-glow">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <h5 class="font-bold text-slate-900 mb-2">Secure Payments</h5>
                <p class="text-sm text-slate-500">Your data and transactions are protected with industry-standard encryption.</p>
            </div>
            <div class="glass-card rounded-2xl p-6 md:p-8 shadow-soft border-slate-200/50 text-center reveal animate-delay-200">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center mx-auto mb-4 shadow-glow">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h5 class="font-bold text-slate-900 mb-2">24/7 Support</h5>
                <p class="text-sm text-slate-500">Our dedicated team is always here to help with any questions or concerns.</p>
            </div>
        </div>
    </div>
</section>

{{-- Contact CTA --}}
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center reveal">
        <h3 class="text-2xl md:text-3xl font-bold text-slate-900 mb-3">Get in Touch</h3>
        <p class="text-slate-500 mb-6 max-w-md mx-auto">Have questions or feedback? We'd love to hear from you.</p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-6 text-sm text-slate-600">
            <a href="mailto:support@example.com" class="inline-flex items-center gap-2 hover:text-emerald-600 transition-colors">
                <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                support@example.com
            </a>
            <a href="tel:+1234567890" class="inline-flex items-center gap-2 hover:text-emerald-600 transition-colors">
                <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                +1 (234) 567-890
            </a>
            <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 text-white text-sm font-semibold rounded-xl transition-all duration-200 btn-premium shadow-glow">
                Contact Us
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</section>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1 });
        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
    });
</script>
@endpush
@endsection
