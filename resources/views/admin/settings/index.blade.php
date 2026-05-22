@extends('layouts.admin')

@section('title', 'Settings - Admin')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h3 class="text-lg font-bold text-slate-900">Settings</h3>
        <p class="text-sm text-slate-500">Manage your store configuration</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- General Settings --}}
    <div>
        <div class="glass-card rounded-2xl p-6 md:p-8 shadow-soft border-slate-200/50">
            <div class="flex items-center gap-2.5 mb-6">
                <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <h5 class="font-semibold text-slate-900">General Settings</h5>
            </div>
            <form method="POST" action="{{ route('admin.settings.update') }}">
                @csrf @method('PUT')
                <div class="space-y-5">
                    <div>
                        <label for="app_name" class="block text-sm font-medium text-slate-700 mb-1.5">Store Name</label>
                        <input type="text" name="app_name" id="app_name" value="{{ old('app_name', config('app.name')) }}" required
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white/50 text-sm text-slate-900 outline-none transition-all duration-200 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20 @error('app_name') border-red-300 @enderror">
                        @error('app_name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="app_email" class="block text-sm font-medium text-slate-700 mb-1.5">Contact Email</label>
                        <input type="email" name="app_email" id="app_email" value="{{ old('app_email') }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white/50 text-sm text-slate-900 outline-none transition-all duration-200 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20 @error('app_email') border-red-300 @enderror"
                            placeholder="contact@example.com">
                        @error('app_email') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Maintenance Mode</label>
                        <label class="inline-flex items-center gap-2.5 cursor-pointer">
                            <input type="checkbox" name="maintenance_mode" value="1" {{ old('maintenance_mode') ? 'checked' : '' }} class="w-4 h-4 rounded border-slate-300 text-emerald-500 focus:ring-emerald-400/20">
                            <span class="text-sm text-slate-600">Enable maintenance mode</span>
                        </label>
                    </div>
                    <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 text-white text-sm font-semibold rounded-xl transition-all duration-200 btn-premium shadow-glow cursor-pointer">
                        Save Settings
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Right Column --}}
    <div class="space-y-6">
        {{-- System Info --}}
        <div class="glass-card rounded-2xl p-6 shadow-soft border-slate-200/50">
            <div class="flex items-center gap-2.5 mb-4">
                <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9z"/></svg>
                <h5 class="font-semibold text-slate-900">System Info</h5>
            </div>
            <div class="divide-y divide-slate-100 text-sm">
                <div class="flex justify-between py-2.5">
                    <span class="text-slate-400">Laravel Version</span>
                    <span class="font-medium text-slate-700">{{ app()->version() }}</span>
                </div>
                <div class="flex justify-between py-2.5">
                    <span class="text-slate-400">PHP Version</span>
                    <span class="font-medium text-slate-700">{{ phpversion() }}</span>
                </div>
                <div class="flex justify-between py-2.5">
                    <span class="text-slate-400">Environment</span>
                    <span class="inline-flex px-2 py-0.5 rounded-lg text-xs font-semibold {{ app()->environment('production') ? 'text-emerald-700 bg-emerald-50 border border-emerald-200' : 'text-yellow-700 bg-yellow-50 border border-yellow-200' }}">{{ app()->environment() }}</span>
                </div>
                <div class="flex justify-between py-2.5">
                    <span class="text-slate-400">Debug Mode</span>
                    <span class="inline-flex px-2 py-0.5 rounded-lg text-xs font-semibold {{ config('app.debug') ? 'text-red-700 bg-red-50 border border-red-200' : 'text-emerald-700 bg-emerald-50 border border-emerald-200' }}">{{ config('app.debug') ? 'On' : 'Off' }}</span>
                </div>
                <div class="flex justify-between py-2.5">
                    <span class="text-slate-400">Cache Driver</span>
                    <span class="font-medium text-slate-700">{{ config('cache.default') }}</span>
                </div>
                <div class="flex justify-between py-2.5">
                    <span class="text-slate-400">Session Driver</span>
                    <span class="font-medium text-slate-700">{{ config('session.driver') }}</span>
                </div>
            </div>
        </div>

        {{-- Cache Management --}}
        <div class="glass-card rounded-2xl p-6 shadow-soft border-slate-200/50">
            <div class="flex items-center gap-2.5 mb-4">
                <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                <h5 class="font-semibold text-slate-900">Cache Management</h5>
            </div>
            <form method="POST" action="{{ route('admin.settings.clear-cache') }}">
                @csrf
                <button type="submit" onclick="return confirm('Clear all application cache?')" class="w-full flex items-center justify-center gap-2 py-2.5 px-4 text-sm font-medium text-red-600 bg-red-50 hover:bg-red-100 rounded-xl transition-all duration-200 cursor-pointer border border-red-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    Clear All Cache
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
