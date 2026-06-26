<div class="flex flex-col h-full">
    {{-- Logo --}}
    <div class="h-14 flex items-center px-4 border-b border-gray-100">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
            <img src="{{ asset('images/ikon.png') }}" alt="SyncTask" class="w-8 h-8 rounded-lg object-cover">
            <span class="font-bold text-indigo-600 text-base">SyncTask</span>
        </a>
    </div>

    {{-- Navigation Links --}}
    <nav class="flex-1 px-3 py-3 space-y-0.5 overflow-y-auto">
        {{-- Dashboard --}}
        <a href="{{ route('dashboard') }}"
            class="{{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50' }} flex items-center gap-3 px-3 py-2 text-sm rounded-lg transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            Dashboard
        </a>

        {{-- Profile --}}
        <a href="{{ route('profile.edit') }}"
            class="{{ request()->routeIs('profile.edit') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50' }} flex items-center gap-3 px-3 py-2 text-sm rounded-lg transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            Profil
        </a>

        {{-- Divider --}}
        <div class="border-t border-gray-100 my-3"></div>

        {{-- Buat Kelompok --}}
        <a href="{{ route('groups.create') }}"
            class="text-gray-500 hover:text-gray-700 hover:bg-gray-50 flex items-center gap-3 px-3 py-2 text-sm rounded-lg transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            Buat Kelompok
        </a>

        {{-- Gabung Kelompok --}}
        <a href="{{ route('groups.joinForm') }}"
            class="text-gray-500 hover:text-gray-700 hover:bg-gray-50 flex items-center gap-3 px-3 py-2 text-sm rounded-lg transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
            </svg>
            Gabung Kelompok
        </a>

        {{-- Divider --}}
        <div class="border-t border-gray-100 my-3"></div>

        {{-- Label: Kelompok --}}
        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-3 mb-1">Kelompok</p>

        {{-- Groups List --}}
        @php
            $userGroups = auth()->user()->groupMembers()
                ->with(['group' => function($q) {
                    $q->where('is_archived', false);
                }, 'group.messages'])
                ->whereHas('group', fn($q) => $q->where('is_archived', false))
                ->get()
                ->map(function($member) {
                    $group = $member->group;
                    $memberId = auth()->id();
                    // Unread = messages not from current user AND created after last_read_at (or all if never read)
                    $unreadCount = $group->messages
                        ->where('user_id', '!=', $memberId)
                        ->filter(fn($msg) => !$member->last_read_at || $msg->created_at->gt($member->last_read_at))
                        ->count();
                    return [
                        'group' => $group,
                        'role' => $member->role,
                        'unread' => $unreadCount,
                    ];
                })
                ->sortBy(fn($item) => $item['group']->nama_kelompok);
        @endphp

        @forelse($userGroups as $item)
            @php $group = $item['group']; @endphp
            <a href="{{ route('groups.show', $group) }}"
                class="{{ request()->routeIs('groups.show') && request()->route('group')?->id === $group->id ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50' }} flex items-center gap-3 px-3 py-2 text-sm rounded-lg transition-colors group">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span class="flex-1 truncate">{{ $group->nama_kelompok }}</span>
                <span data-unread-group="{{ $group->id }}"
                    class="bg-red-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center flex-shrink-0 {{ $item['unread'] > 0 ? '' : 'hidden' }}">
                    {{ $item['unread'] > 9 ? '9+' : ($item['unread'] > 0 ? $item['unread'] : '0') }}
                </span>
            </a>
        @empty
            <p class="text-xs text-gray-400 px-3 py-2">Belum ada kelompok</p>
        @endforelse
    </nav>

    {{-- User Info at Bottom --}}
    <div class="px-3 py-3 border-t border-gray-100">
        <div class="flex items-center gap-3 px-3 py-2">
            <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center flex-shrink-0">
                <span class="text-white text-xs font-bold">{{ substr(Auth::user()->name, 0, 1) }}</span>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-800 truncate">{{ Auth::user()->name }}</p>
                <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" class="mt-1">
            @csrf
            <button type="submit" class="w-full text-left text-gray-500 hover:text-red-600 flex items-center gap-3 px-3 py-2 text-sm rounded-lg hover:bg-red-50 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                Logout
            </button>
        </form>
    </div>
</div>
