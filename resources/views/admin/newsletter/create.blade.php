@extends('layouts.admin')

@section('title', 'Send Newsletter - Admin')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h3 class="text-lg font-bold text-slate-900">Send Newsletter</h3>
        <p class="text-sm text-slate-500">Send a promotional email to all active subscribers</p>
    </div>
    <a href="{{ route('admin.newsletter.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 rounded-xl transition-all duration-200">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Back to Subscribers
    </a>
</div>

<div class="max-w-2xl">
    <div class="glass-card rounded-2xl p-6 shadow-soft border-slate-200/50">
        <form method="POST" action="{{ route('admin.newsletter.send') }}">
            @csrf
            <div class="mb-4">
                <label for="subject" class="block text-sm font-medium text-slate-700 mb-1.5">Email Subject <span class="text-red-400">*</span></label>
                <input type="text" name="subject" id="subject" value="{{ old('subject') }}" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white/50 text-sm text-slate-900 placeholder-slate-400 outline-none transition-all duration-200 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20 @error('subject') border-red-300 @enderror"
                    placeholder="e.g. Summer Sale - 20% Off Everything!">
                @error('subject') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>
            <div class="mb-4">
                <label for="body" class="block text-sm font-medium text-slate-700 mb-1.5">Email Body <span class="text-red-400">*</span></label>
                <textarea name="body" id="body" rows="12" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white/50 text-sm text-slate-900 placeholder-slate-400 outline-none transition-all duration-200 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20 @error('body') border-red-300 @enderror"
                    placeholder="Write your newsletter content here...">{{ old('body') }}</textarea>
                @error('body') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                <p class="mt-1 text-xs text-slate-400">Plain text only. Line breaks will be preserved.</p>
            </div>
            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 text-white text-sm font-semibold rounded-xl transition-all duration-200 btn-premium shadow-glow cursor-pointer"
                    onclick="return confirm('Send this newsletter to all active subscribers?')">
                    Send to All Subscribers
                </button>
                <a href="{{ route('admin.newsletter.index') }}" class="px-6 py-2.5 text-sm font-medium text-slate-600 bg-slate-50 hover:bg-slate-100 rounded-xl transition-all duration-200">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
