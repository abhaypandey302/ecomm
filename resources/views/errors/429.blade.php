@extends('layouts.app')

@section('title', '429 Too Many Requests - ' . config('app.name', 'Ecommerce'))

@section('content')
<div class="min-h-[calc(100vh-5rem)] flex items-center justify-center py-12 px-4 bg-gradient-to-br from-slate-50 via-white to-emerald-50/30 relative overflow-hidden">
    <div class="absolute inset-0 bg-grid opacity-[0.03]"></div>
    <div class="text-center max-w-md relative">
        <div class="text-8xl font-extrabold text-gradient mb-4">429</div>
        <h2 class="text-2xl font-bold text-slate-900 mb-2">Too Many Requests</h2>
        <p class="text-slate-500 mb-8">You've made too many requests. Please wait a moment and try again.</p>
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-6 py-2.5 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 text-white text-sm font-semibold rounded-xl transition-all duration-200 btn-premium shadow-glow">Back to Home</a>
    </div>
</div>
@endsection
