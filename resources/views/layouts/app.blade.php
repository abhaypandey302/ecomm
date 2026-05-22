<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Ecommerce'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
    @stack('styles')
</head>
<body class="bg-white text-slate-900 antialiased">
    @include('layouts.partials.navbar')

    <main>
        @if(session('success'))
            <div class="fixed top-20 left-1/2 -translate-x-1/2 z-50 animate-slideDown" id="flash-message">
                <div class="glass-card rounded-2xl px-6 py-3 flex items-center gap-3 shadow-glass border-emerald-200/50">
                    <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="text-sm font-medium text-slate-700">{{ session('success') }}</span>
                    <button onclick="document.getElementById('flash-message').remove()" class="ml-2 text-slate-400 hover:text-slate-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="fixed top-20 left-1/2 -translate-x-1/2 z-50 animate-slideDown" id="flash-message-error">
                <div class="glass-card rounded-2xl px-6 py-3 flex items-center gap-3 shadow-glass border-red-200/50">
                    <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="text-sm font-medium text-slate-700">{{ session('error') }}</span>
                    <button onclick="document.getElementById('flash-message-error').remove()" class="ml-2 text-slate-400 hover:text-slate-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        @endif

        @if(session('warning'))
            <div class="fixed top-20 left-1/2 -translate-x-1/2 z-50 animate-slideDown" id="flash-message-warning">
                <div class="glass-card rounded-2xl px-6 py-3 flex items-center gap-3 shadow-glass border-yellow-200/50">
                    <svg class="w-5 h-5 text-yellow-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                    </svg>
                    <span class="text-sm font-medium text-slate-700">{{ session('warning') }}</span>
                    <button onclick="document.getElementById('flash-message-warning').remove()" class="ml-2 text-slate-400 hover:text-slate-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        @endif

        @if(session('info'))
            <div class="fixed top-20 left-1/2 -translate-x-1/2 z-50 animate-slideDown" id="flash-message-info">
                <div class="glass-card rounded-2xl px-6 py-3 flex items-center gap-3 shadow-glass border-blue-200/50">
                    <svg class="w-5 h-5 text-blue-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="text-sm font-medium text-slate-700">{{ session('info') }}</span>
                    <button onclick="document.getElementById('flash-message-info').remove()" class="ml-2 text-slate-400 hover:text-slate-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    @include('layouts.partials.footer')

    @stack('scripts')

    <script>
        // Auto-dismiss flash messages
        const flashIds = ['flash-message', 'flash-message-error', 'flash-message-warning', 'flash-message-info'];
        setTimeout(() => {
            flashIds.forEach(id => {
                const el = document.getElementById(id);
                if (el) el.style.opacity = '0';
            });
        }, 4000);
        setTimeout(() => {
            flashIds.forEach(id => {
                const el = document.getElementById(id);
                if (el) el.remove();
            });
        }, 5000);
    </script>
</body>
</html>
