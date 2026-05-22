@extends('layouts.admin')

@section('title', 'Mail Settings - Admin')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h3 class="text-lg font-bold text-slate-900">Mail Settings</h3>
        <p class="text-sm text-slate-500">Configure SMTP and email delivery settings</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- SMTP Settings --}}
    <div class="glass-card rounded-2xl p-6 shadow-soft border-slate-200/50">
        <div class="flex items-center gap-2.5 mb-5">
            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            <h5 class="font-semibold text-slate-900">SMTP Configuration</h5>
        </div>

        <form method="POST" action="{{ route('admin.mail-settings.update') }}">
            @csrf @method('PUT')

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">Mail Driver</label>
                    <select name="mail_mailer" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-900 outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20">
                        @foreach(['smtp', 'sendmail', 'log', 'ses', 'postmark', 'resend'] as $driver)
                            <option value="{{ $driver }}" {{ ($settings['mail_mailer'] ?? 'smtp') === $driver ? 'selected' : '' }}>{{ ucfirst($driver) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">SMTP Host</label>
                    <input type="text" name="mail_host" value="{{ $settings['mail_host'] ?? '' }}"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-900 outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20"
                        placeholder="smtp.gmail.com">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1">Port</label>
                        <input type="text" name="mail_port" value="{{ $settings['mail_port'] ?? '587' }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-900 outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1">Encryption</label>
                        <select name="mail_encryption" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-900 outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20">
                            <option value="tls" {{ ($settings['mail_encryption'] ?? 'tls') === 'tls' ? 'selected' : '' }}>TLS</option>
                            <option value="ssl" {{ ($settings['mail_encryption'] ?? '') === 'ssl' ? 'selected' : '' }}>SSL</option>
                            <option value="" {{ ($settings['mail_encryption'] ?? '') === '' ? 'selected' : '' }}>None</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">Username</label>
                    <input type="text" name="mail_username" value="{{ $settings['mail_username'] ?? '' }}"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-900 outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20"
                        placeholder="your@email.com">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">Password</label>
                    <input type="password" name="mail_password" value=""
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-900 outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20"
                        placeholder="Leave empty to keep current">
                    <p class="mt-1 text-xs text-slate-400">Leave blank to keep existing password.</p>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">From Address</label>
                    <input type="email" name="mail_from_address" value="{{ $settings['mail_from_address'] ?? '' }}"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-900 outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20"
                        placeholder="noreply@goshop.com">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">From Name</label>
                    <input type="text" name="mail_from_name" value="{{ $settings['mail_from_name'] ?? 'GoShop' }}"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-900 outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20">
                </div>
            </div>

            <div class="mt-6">
                <button type="submit" class="w-full py-2.5 px-4 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 text-white text-sm font-semibold rounded-xl transition-all duration-200 btn-premium shadow-glow cursor-pointer">
                    Save Settings
                </button>
            </div>
        </form>
    </div>

    {{-- Test Email --}}
    <div class="space-y-6">
        <div class="glass-card rounded-2xl p-6 shadow-soft border-slate-200/50">
            <div class="flex items-center gap-2.5 mb-5">
                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <h5 class="font-semibold text-slate-900">Test Mail Configuration</h5>
            </div>
            <p class="text-sm text-slate-500 mb-4">Send a test email to verify your configuration is working.</p>
            <form method="POST" action="{{ route('admin.mail-settings.test') }}">
                @csrf
                <div class="flex gap-2">
                    <input type="email" name="test_email" required placeholder="your@email.com"
                        class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-900 outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20">
                    <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-400 hover:to-blue-500 text-white text-sm font-semibold rounded-xl transition-all duration-200 btn-premium shadow-glow cursor-pointer">
                        Send Test
                    </button>
                </div>
            </form>
        </div>

        {{-- Quick Help --}}
        <div class="glass-card rounded-2xl p-6 shadow-soft border-slate-200/50">
            <div class="flex items-center gap-2.5 mb-4">
                <svg class="w-5 h-5 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <h5 class="font-semibold text-slate-900">Quick Setup Guides</h5>
            </div>
            <div class="space-y-4 text-sm">
                <details class="group">
                    <summary class="flex items-center gap-2 font-semibold text-slate-700 cursor-pointer hover:text-emerald-600">Gmail SMTP</summary>
                    <div class="mt-2 pl-4 text-slate-500 space-y-1 text-xs leading-relaxed">
                        <p><strong class="text-slate-700">Host:</strong> smtp.gmail.com</p>
                        <p><strong class="text-slate-700">Port:</strong> 587</p>
                        <p><strong class="text-slate-700">Encryption:</strong> TLS</p>
                        <p><strong class="text-slate-700">Username:</strong> Your full Gmail address</p>
                        <p><strong class="text-slate-700">Password:</strong> Use an <a href="https://support.google.com/accounts/answer/185833" target="_blank" class="text-emerald-600 hover:underline">App Password</a> (not your regular password)</p>
                        <p class="mt-2 text-yellow-600">⚠️ You need 2FA enabled on your Google Account to create App Passwords.</p>
                    </div>
                </details>
                <details class="group">
                    <summary class="flex items-center gap-2 font-semibold text-slate-700 cursor-pointer hover:text-emerald-600">Mailtrap (Testing)</summary>
                    <div class="mt-2 pl-4 text-slate-500 space-y-1 text-xs leading-relaxed">
                        <p>Great for development/testing. Emails are captured and viewable in your Mailtrap inbox.</p>
                        <p><strong class="text-slate-700">Host:</strong> sandbox.smtp.mailtrap.io</p>
                        <p><strong class="text-slate-700">Port:</strong> 2525</p>
                        <p><strong class="text-slate-700">Encryption:</strong> TLS</p>
                        <p><strong class="text-slate-700">Username/Password:</strong> From your Mailtrap inbox → SMTP Settings</p>
                    </div>
                </details>
            </div>
        </div>
    </div>
</div>
@endsection
