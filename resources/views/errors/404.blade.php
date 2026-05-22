@extends('layouts.app')

@section('title', '404 Not Found - ' . config('app.name', 'Ecommerce'))

@section('content')
<div class="min-h-[calc(100vh-5rem)] flex items-center justify-center py-12 px-4 bg-gradient-to-br from-slate-50 via-white to-emerald-50/30 relative overflow-hidden">
    <div class="absolute inset-0 bg-grid opacity-[0.03]"></div>
    <div class="text-center max-w-md relative">
        <div class="text-8xl font-extrabold text-gradient mb-4">404</div>
        <h2 class="text-2xl font-bold text-slate-900 mb-2">Page Not Found</h2>
        <p class="text-slate-500 mb-8">The page you're looking for doesn't exist or has been moved.</p>
        <div class="flex items-center justify-center gap-3">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-6 py-2.5 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 text-white text-sm font-semibold rounded-xl transition-all duration-200 btn-premium shadow-glow">Back to Home</a>
            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 px-6 py-2.5 text-sm font-medium text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 rounded-xl transition-all duration-200">Browse Products</a>
        </div>
    </div>
</div>
@endsection
