<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <link rel="icon" type="image/png" href="{{ asset('images/ikon.png') }}" sizes="32x32">
        <title>SyncTasks - Kelola Tugas Kelompok dengan Mudah</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">

            {{-- MOBILE HEADER (visible only on mobile) --}}
            <div class="lg:hidden">
                <div x-data="{ open: false }">
                    {{-- Mobile Top Bar --}}
                    <div class="fixed top-0 left-0 right-0 h-14 bg-white border-b border-gray-100 flex items-center justify-between px-4 z-40 lg:hidden">
                        <button @click="open = !open" class="text-gray-500 hover:text-gray-700">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                            <img src="{{ asset('images/ikon.png') }}" alt="SyncTask" class="h-6 w-6 rounded object-cover">
                            <span class="font-bold text-indigo-600">SyncTask</span>
                        </a>
                        <button class="text-gray-400 hover:text-gray-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                        </button>
                    </div>

                    {{-- Mobile Sidebar Overlay --}}
                    <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-black/40 z-40 lg:hidden" @click="open = false"></div>

                    {{-- Mobile Sidebar --}}
                    <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" class="fixed top-0 left-0 h-full w-56 bg-white border-r border-gray-100 z-50 lg:hidden">
                        @include('layouts.sidebar-content')
                    </div>
                </div>
            </div>

            {{-- DESKTOP SIDEBAR (fixed left) --}}
            <div class="hidden lg:block fixed top-0 left-0 h-full w-56 bg-white border-r border-gray-100 z-30">
                @include('layouts.sidebar-content')
            </div>

            {{-- MAIN CONTENT AREA --}}
            <div class="lg:ml-56 min-h-screen flex flex-col">
                {{-- Top Header (desktop) --}}
                <header class="hidden lg:flex h-14 bg-white border-b border-gray-100 items-center justify-between px-6">
                    <div class="text-sm text-gray-500">
                        {{ $headerTitle ?? 'Dashboard' }}
                    </div>
                    <div class="flex items-center gap-4">
                        <button class="text-gray-400 hover:text-gray-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                        </button>
                        <div class="flex items-center gap-2">
                            <span class="text-sm text-gray-700">{{ Auth::user()->name }}</span>
                            <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                                <span class="text-white text-xs font-bold">{{ substr(Auth::user()->name, 0, 1) }}</span>
                            </div>
                        </div>
                    </div>
                </header>

                {{-- Page Content --}}
                <main class="flex-1 p-6 lg:p-8 pt-20 lg:pt-8">
                    {{ $slot }}
                </main>
            </div>

        </div>

        {{-- Unread Message Polling Script --}}
        <script>
            (function() {
                const POLL_INTERVAL = 5000; // 5 seconds
                let pollTimer = null;

                function updateUnreadBadges(counts) {
                    for (const [groupId, count] of Object.entries(counts)) {
                        const badge = document.querySelector(`[data-unread-group="${groupId}"]`);
                        if (!badge) continue;

                        if (count > 0) {
                            badge.textContent = count > 9 ? '9+' : count;
                            badge.classList.remove('hidden');
                        } else {
                            badge.classList.add('hidden');
                        }
                    }
                }

                async function fetchUnreadCounts() {
                    try {
                        const response = await fetch('/dashboard/unread-counts');
                        if (!response.ok) return;
                        const counts = await response.json();
                        updateUnreadBadges(counts);
                    } catch (e) {
                        // Silently fail - don't spam console
                    }
                }

                function startPolling() {
                    if (pollTimer) return;
                    // Initial fetch
                    fetchUnreadCounts();
                    pollTimer = setInterval(fetchUnreadCounts, POLL_INTERVAL);
                }

                function stopPolling() {
                    if (pollTimer) {
                        clearInterval(pollTimer);
                        pollTimer = null;
                    }
                }

                // Start polling when page loads
                startPolling();

                // Pause polling when tab is hidden, resume when visible
                document.addEventListener('visibilitychange', function() {
                    if (document.visibilityState === 'hidden') {
                        // Keep running but could pause if needed
                    } else {
                        // Refresh on tab focus
                        fetchUnreadCounts();
                    }
                });
            })();
        </script>
    </body>
</html>
