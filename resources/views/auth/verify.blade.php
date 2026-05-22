@extends('layouts.app')

@section('title', 'Verify Email - ' . config('app.name', 'Ecommerce'))

@section('content')
<div class="min-h-[calc(100vh-5rem)] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-slate-50 via-white to-emerald-50/30 relative overflow-hidden">
    <div class="absolute inset-0 bg-grid opacity-[0.03]"></div>
    <div class="absolute top-20 left-20 w-72 h-72 bg-emerald-500/5 rounded-full blur-3xl"></div>
    <div class="absolute bottom-20 right-20 w-72 h-72 bg-yellow-500/5 rounded-full blur-3xl"></div>

    <div class="w-full max-w-md relative">
        <div class="glass-card rounded-2xl p-8 shadow-glass border-slate-200/50 text-center">
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center mx-auto mb-4 shadow-glow">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-slate-900 mb-3">Verify Your Email</h2>
            <p class="text-sm text-slate-500 mb-6 leading-relaxed">
                Before proceeding, please check your email for a verification link.
                If you did not receive the email, we can send you another.
            </p>

            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="w-full py-2.5 px-4 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 text-white text-sm font-semibold rounded-xl transition-all duration-200 btn-premium shadow-glow cursor-pointer">
                    Resend Verification Email
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
