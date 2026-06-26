<x-app-layout>
    <x-slot name="header">
        Dashboard
    </x-slot>

    <div class="space-y-6">

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-xl text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- PHP: Data Preparation --}}
        @php
            $today     = \Carbon\Carbon::today();
            $userId    = auth()->id();
            $userName  = auth()->user()->name;

            // Get all group memberships with data
            $semuaKelompok = auth()->user()->groupMembers()
                ->with(['group.tasks.members', 'group.ketua'])
                ->get();
            $aktif = $semuaKelompok->filter(fn($m) => !$m->group->is_archived);
            $diarsipkan = $semuaKelompok->filter(fn($m) => $m->group->is_archived);

            // Get user's role in each group
            $groupsAsKetua = $aktif->filter(fn($m) => $m->role === 'ketua');
            $groupsAsAnggota = $aktif->filter(fn($m) => $m->role === 'anggota');
            $isAnyKetua = $groupsAsKetua->count() > 0;

            // Stats calculations
            $totalKelompok = $aktif->count();
            $totalTugas = $aktif->flatMap(fn($m) => $m->group->tasks)->count();
            $tugasSelesai = $aktif->flatMap(fn($m) => $m->group->tasks)->where('status', 'selesai')->count();
            $deadlineDekat = $aktif->flatMap(fn($m) => $m->group->tasks)
                ->filter(fn($t) => $t->status !== 'selesai')
                ->filter(fn($t) => \Carbon\Carbon::parse($t->deadline)->between($today, $today->copy()->addDays(3)))
                ->count();

            // Get pending tasks for ketua (all incomplete tasks from groups they lead)
            $pendingTasks = collect();
            $createTaskGroups = collect();
            foreach ($groupsAsKetua as $member) {
                $group = $member->group;
                $groupPending = $group->tasks->filter(fn($t) => $t->status !== 'selesai');
                foreach ($groupPending as $task) {
                    $pendingTasks->push([
                        'task' => $task,
                        'group' => $group,
                    ]);
                }
                $createTaskGroups->push($group);
            }

            // Get pending tasks for anggota (tasks assigned to them that are incomplete)
            $myPendingTasks = \App\Models\TaskMember::where('user_id', $userId)
                ->whereNotIn('status', ['selesai'])
                ->with(['task.group', 'task.members'])
                ->get()
                ->map(fn($tm) => [
                    'task' => $tm->task,
                    'group' => $tm->task->group,
                    'status' => $tm->status,
                ])
                ->filter(fn($item) => $item['task'] !== null && $item['group'] !== null && !$item['group']->is_archived);
        @endphp

        {{-- PAGE HEADER --}}
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Selamat datang, {{ $userName }}! 👋</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola tugasmu bersama kelompok dengan mudah.</p>
        </div>

        {{-- STATS ROW --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            {{-- Total Kelompok --}}
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-800">{{ $totalKelompok }}</p>
                        <p class="text-sm text-gray-500 mt-1">Total Kelompok</p>
                    </div>
                    <div class="bg-indigo-50 p-2 rounded-lg">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Total Tugas --}}
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-800">{{ $totalTugas }}</p>
                        <p class="text-sm text-gray-500 mt-1">Total Tugas</p>
                    </div>
                    <div class="bg-indigo-50 p-2 rounded-lg">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Tugas Selesai --}}
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-2xl font-bold text-emerald-600">{{ $tugasSelesai }}</p>
                        <p class="text-sm text-gray-500 mt-1">Tugas Selesai</p>
                    </div>
                    <div class="bg-emerald-50 p-2 rounded-lg">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Deadline Dekat --}}
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-2xl font-bold {{ $deadlineDekat > 0 ? 'text-amber-600' : 'text-gray-800' }}">{{ $deadlineDekat }}</p>
                        <p class="text-sm text-gray-500 mt-1">Deadline Dekat</p>
                    </div>
                    <div class="bg-amber-50 p-2 rounded-lg">
                        <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- DEADLINE ALERT --}}
        @php
            $deadlines = \App\Models\TaskMember::where('user_id', $userId)
                ->whereNotIn('status', ['selesai'])
                ->with(['task' => function($q) use ($today) {
                    $q->where('status', '!=', 'selesai')
                      ->whereBetween('deadline', [$today, $today->copy()->addDays(3)])
                      ->with('group');
                }])
                ->get()
                ->filter(fn($tm) => $tm->task !== null);
        @endphp

        @if($deadlines->isNotEmpty())
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <div>
                        <p class="text-sm font-semibold text-amber-800">Tugas mendekati deadline!</p>
                        <div class="mt-2 space-y-1">
                            @foreach($deadlines as $tm)
                                <div class="flex items-center gap-2 text-sm">
                                    <span class="text-gray-700">{{ $tm->task->judul }}</span>
                                    <span class="text-gray-400">·</span>
                                    <span class="text-gray-500">{{ $tm->task->group->nama_kelompok }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- TWO COLUMN LAYOUT --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- LEFT: Kelompok Aktif (col-span-2) --}}
            <div class="lg:col-span-2 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-gray-800">Kelompok Aktif</h2>
                    @if($totalKelompok > 0)
                        <span class="bg-indigo-100 text-indigo-700 text-xs font-bold px-2.5 py-1 rounded-full">
                            {{ $totalKelompok }}
                        </span>
                    @endif
                </div>

                @if($aktif->isEmpty())
                    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-8 text-center">
                        <div class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <p class="font-medium text-gray-500">Belum ada kelompok</p>
                        <p class="text-sm text-gray-400 mt-1">Buat atau gabung kelompok untuk memulai.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($aktif as $member)
                            @php
                                $group = $member->group;
                                $total = $group->tasks->count();
                                $selesai = $group->tasks->where('status', 'selesai')->count();
                                $persen = $total > 0 ? round(($selesai / $total) * 100) : 0;
                            @endphp
                            <a href="{{ route('groups.show', $group) }}"
                                class="bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow p-5 block">
                                <div class="flex items-start justify-between mb-3">
                                    <h3 class="font-semibold text-gray-800 text-sm">{{ $group->nama_kelompok }}</h3>
                                    <span class="text-xs px-2 py-0.5 rounded-lg font-semibold {{ $member->role === 'ketua' ? 'bg-indigo-100 text-indigo-700' : 'bg-purple-100 text-purple-700' }}">
                                        {{ $member->role === 'ketua' ? 'Ketua' : 'Anggota' }}
                                    </span>
                                </div>
                                <p class="text-sm text-indigo-600 font-medium mb-1">{{ $group->mata_pelajaran }}</p>
                                <p class="text-sm text-gray-500 truncate mb-3">{{ $group->deskripsi ?? '-' }}</p>

                                @if($total > 0)
                                    <div class="mb-3">
                                        <div class="flex justify-between text-xs text-gray-500 mb-1">
                                            <span>Progress</span>
                                            <span class="font-semibold text-indigo-600">{{ $persen }}%</span>
                                        </div>
                                        <div class="bg-gray-200 rounded-full h-2">
                                            <div class="bg-indigo-600 h-2 rounded-full" style="width: {{ $persen }}%;"></div>
                                        </div>
                                    </div>
                                @else
                                    <div class="bg-gray-50 rounded-lg px-3 py-2 mb-3 text-center">
                                        <p class="text-xs text-gray-400">Belum ada tugas</p>
                                    </div>
                                @endif

                                <div class="flex items-center justify-between text-xs text-gray-500 border-t border-gray-100 pt-3">
                                    <span class="font-mono text-indigo-600">Kode: {{ $group->kode_unik }}</span>
                                    <span>{{ $group->ketua->name }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif

                {{-- Archived Groups --}}
                @if($diarsipkan->isNotEmpty())
                    <div class="mt-4">
                        <h3 class="text-sm font-semibold text-gray-500 mb-3">Diarsipkan</h3>
                        <div class="space-y-2">
                            @foreach($diarsipkan as $member)
                                @php $group = $member->group; @endphp
                                <a href="{{ route('groups.archived.show', $group) }}"
                                    class="bg-gray-50 rounded-xl border border-gray-200 p-4 flex items-center justify-between opacity-75 hover:opacity-100 transition-opacity">
                                    <div>
                                        <span class="font-medium text-gray-600 text-sm">{{ $group->nama_kelompok }}</span>
                                        <span class="text-xs text-gray-400 ml-2">{{ $group->mata_pelajaran }}</span>
                                    </div>
                                    <span class="text-xs bg-gray-200 text-gray-600 px-2 py-0.5 rounded-lg">Arsip</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- RIGHT: Tugasku / Semua Tugas Pending (col-span-1) --}}
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-gray-800">
                        {{ $isAnyKetua ? 'Semua Tugas Pending' : 'Tugasku' }}
                    </h2>
                </div>

                <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                    @if($isAnyKetua)
                        {{-- KETUA VIEW: All pending tasks from groups they lead --}}
                        @if($pendingTasks->isEmpty())
                            <div class="p-6 text-center">
                                <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center mx-auto mb-2">
                                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <p class="font-medium text-gray-600">Semua tugas selesai! 🎉</p>
                            </div>
                        @else
                            <div class="divide-y divide-gray-50">
                                @foreach($pendingTasks->take(8) as $item)
                                    @php
                                        $task = $item['task'];
                                        $group = $item['group'];
                                        $deadline = \Carbon\Carbon::parse($task->deadline);
                                        $diff = $today->diffInDays($deadline);
                                        $isOverdue = $deadline->lt($today);
                                    @endphp
                                    <a href="{{ route('groups.show', $group) }}" class="flex items-start justify-between p-4 hover:bg-gray-50 transition-colors">
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-gray-800 truncate">{{ $task->judul }}</p>
                                            <p class="text-xs text-gray-400 mt-0.5">{{ $group->nama_kelompok }}</p>
                                            <div class="flex items-center gap-2 mt-1">
                                                @php
                                                    $assigneeNames = $task->members->take(2)->map(fn($m) => $m->user->name)->toArray();
                                                    $assigneeText = implode(', ', $assigneeNames);
                                                    if ($task->members->count() > 2) {
                                                        $assigneeText .= ' +' . ($task->members->count() - 2);
                                                    }
                                                @endphp
                                                <span class="text-xs text-gray-500">{{ $assigneeText }}</span>
                                            </div>
                                        </div>
                                        <div class="flex flex-col items-end gap-1 ml-3">
                                            <span class="text-xs px-2 py-0.5 rounded-full font-semibold
                                                {{ $isOverdue ? 'bg-red-100 text-red-700' :
                                                   ($diff <= 3 ? 'bg-amber-100 text-amber-700' :
                                                   'bg-gray-100 text-gray-600') }}">
                                                {{ $isOverdue ? 'Terlambat' : ($diff === 0 ? 'Hari ini' : $diff . ' hari') }}
                                            </span>
                                            <span class="text-xs px-2 py-0.5 rounded-full font-semibold
                                                {{ $task->status === 'menunggu' ? 'bg-blue-100 text-blue-700' :
                                                   ($task->status === 'proses' ? 'bg-amber-100 text-amber-700' :
                                                   'bg-red-100 text-red-700') }}">
                                                {{ $task->status === 'menunggu' ? 'Menunggu' :
                                                   ($task->status === 'proses' ? 'Proses' : 'Belum') }}
                                            </span>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                            @if($pendingTasks->count() > 8)
                                <div class="p-3 text-center border-t border-gray-100">
                                    <span class="text-xs text-gray-500">+{{ $pendingTasks->count() - 8 }} tugas lainnya</span>
                                </div>
                            @endif
                        @endif
                    @else
                        {{-- ANGGOTA VIEW: Tasks assigned to this user --}}
                        @if($myPendingTasks->isEmpty())
                            <div class="p-6 text-center">
                                <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center mx-auto mb-2">
                                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <p class="font-medium text-gray-600">Tidak ada tugas untukmu saat ini.</p>
                            </div>
                        @else
                            <div class="divide-y divide-gray-50">
                                @foreach($myPendingTasks->take(8) as $item)
                                    @php
                                        $task = $item['task'];
                                        $group = $item['group'];
                                        $deadline = \Carbon\Carbon::parse($task->deadline);
                                        $diff = $today->diffInDays($deadline);
                                        $isOverdue = $deadline->lt($today);
                                    @endphp
                                    <a href="{{ route('groups.show', $group) }}" class="flex items-start justify-between p-4 hover:bg-gray-50 transition-colors">
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-gray-800 truncate">{{ $task->judul }}</p>
                                            <p class="text-xs text-gray-400 mt-0.5">{{ $group->nama_kelompok }}</p>
                                        </div>
                                        <div class="flex flex-col items-end gap-1 ml-3">
                                            <span class="text-xs px-2 py-0.5 rounded-full font-semibold
                                                {{ $isOverdue ? 'bg-red-100 text-red-700' :
                                                   ($diff <= 3 ? 'bg-amber-100 text-amber-700' :
                                                   'bg-gray-100 text-gray-600') }}">
                                                {{ $isOverdue ? 'Terlambat' : ($diff === 0 ? 'Hari ini' : $diff . ' hari') }}
                                            </span>
                                            <span class="text-xs px-2 py-0.5 rounded-full font-semibold
                                                {{ $item['status'] === 'menunggu' ? 'bg-blue-100 text-blue-700' :
                                                   ($item['status'] === 'proses' ? 'bg-amber-100 text-amber-700' :
                                                   'bg-red-100 text-red-700') }}">
                                                {{ $item['status'] === 'menunggu' ? 'Menunggu' :
                                                   ($item['status'] === 'proses' ? 'Proses' : 'Belum') }}
                                            </span>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                            @if($myPendingTasks->count() > 8)
                                <div class="p-3 text-center border-t border-gray-100">
                                    <span class="text-xs text-gray-500">+{{ $myPendingTasks->count() - 8 }} tugas lainnya</span>
                                </div>
                            @endif
                        @endif
                    @endif
                </div>
            </div>

        </div>

    </div>
</x-app-layout>
