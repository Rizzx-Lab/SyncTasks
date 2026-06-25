<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- NOTIFIKASI DEADLINE --}}
        @php
            $today     = \Carbon\Carbon::today();
            $userId    = auth()->id();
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
            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-6">
                <p class="text-sm font-bold text-yellow-700 mb-2">⚠️ Perhatian! Ada tugas yang mendekati deadline</p>
                <div class="space-y-1">
                    @foreach($deadlines as $tm)
                        @php
                            $deadline = \Carbon\Carbon::parse($tm->task->deadline);
                            $diff     = $today->diffInDays($deadline);
                            $label    = match(true) {
                                $diff === 0 => 'Hari ini!',
                                $diff === 1 => 'Besok!',
                                default     => $diff . ' hari lagi',
                            };
                        @endphp
                        <div class="flex justify-between items-center bg-yellow-100 rounded-lg px-3 py-2">
                            <div>
                                <span class="text-xs font-semibold text-yellow-800">{{ $tm->task->judul }}</span>
                                <span class="text-xs text-yellow-600 ml-1">· {{ $tm->task->group->nama_kelompok }}</span>
                            </div>
                            <span class="text-xs font-bold px-2 py-0.5 rounded-full
                                {{ $diff === 0 ? 'bg-red-500 text-white' :
                                   ($diff === 1 ? 'bg-orange-400 text-white' :
                                   'bg-yellow-400 text-yellow-900') }}">
                                {{ $label }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @php
            $semuaKelompok = auth()->user()->groupMembers()->with('group.tasks', 'group.ketua')->get();
            $aktif         = $semuaKelompok->filter(fn($m) => !$m->group->is_archived);
            $diarsipkan    = $semuaKelompok->filter(fn($m) => $m->group->is_archived);
        @endphp

        {{-- KELOMPOK AKTIF --}}
        <div class="mb-10">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-800">Kelompok Aktif</h3>
                <div style="display: flex; gap: 10px;">
                    <a href="{{ route('groups.create') }}"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2 rounded-lg text-sm shadow transition">
                        + Buat Kelompok
                    </a>
                    <a href="{{ route('groups.joinForm') }}"
                        class="bg-white border border-indigo-300 hover:border-indigo-500 text-indigo-600 font-semibold px-4 py-2 rounded-lg text-sm transition">
                        Gabung Kelompok
                    </a>
                </div>
            </div>

            @if($aktif->isEmpty())
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-8 text-center text-gray-400">
                    <p class="font-semibold text-gray-500">Belum ada kelompok aktif</p>
                    <p class="text-sm mt-1">Buat kelompok baru atau gabung dengan kode kelompok.</p>
                </div>
            @else
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 16px;">
                    @foreach($aktif as $member)
                        @php
                            $group   = $member->group;
                            $total   = $group->tasks->count();
                            $selesai = $group->tasks->where('status', 'selesai')->count();
                            $persen  = $total > 0 ? round(($selesai / $total) * 100) : 0;
                        @endphp
                        <a href="{{ route('groups.show', $group) }}"
                            class="bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition p-5 block">
                            <div class="flex justify-between items-start mb-2">
                                <h4 class="font-bold text-gray-800 text-sm">{{ $group->nama_kelompok }}</h4>
                                <span class="text-xs px-2 py-1 rounded-full font-semibold
                                    {{ $member->role === 'ketua' ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-500' }}">
                                    {{ $member->role === 'ketua' ? 'Ketua' : 'Anggota' }}
                                </span>
                            </div>
                            <p class="text-xs text-indigo-500 font-semibold mb-1">{{ $group->mata_pelajaran }}</p>
                            <p class="text-xs text-gray-400 mb-3">{{ $group->deskripsi ?? '-' }}</p>

                            @if($total > 0)
                                <div class="mb-2">
                                    <div class="flex justify-between text-xs text-gray-400 mb-1">
                                        <span>Progress Tugas</span>
                                        <span>{{ $selesai }}/{{ $total }} ({{ $persen }}%)</span>
                                    </div>
                                    <div style="background: #e5e7eb; border-radius: 999px; height: 5px;">
                                        <div style="background: #4f46e5; border-radius: 999px; height: 5px; width: {{ $persen }}%;"></div>
                                    </div>
                                </div>
                            @else
                                <p class="text-xs text-gray-300 mb-2">Belum ada tugas</p>
                            @endif

                            <div class="border-t pt-2 mt-2 flex justify-between items-center">
                                <p class="text-xs text-gray-400">Kode: <span class="font-mono font-bold text-indigo-600">{{ $group->kode_unik }}</span></p>
                                <p class="text-xs text-gray-400">Ketua: {{ $group->ketua->name }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- KELOMPOK DIARSIPKAN --}}
        @if($diarsipkan->isNotEmpty())
            <div>
                <h3 class="text-lg font-bold text-gray-800 mb-4">Kelompok Diarsipkan</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 16px;">
                    @foreach($diarsipkan as $member)
                        @php $group = $member->group; @endphp
                        <a href="{{ route('groups.archived.show', $group) }}"
                            class="bg-gray-50 rounded-xl border border-gray-200 hover:shadow-md transition p-5 block opacity-75">
                            <div class="flex justify-between items-start mb-2">
                                <h4 class="font-bold text-gray-600 text-sm">{{ $group->nama_kelompok }}</h4>
                                <span class="text-xs px-2 py-1 rounded-full font-semibold bg-gray-200 text-gray-500">
                                    Arsip
                                </span>
                            </div>
                            <p class="text-xs text-gray-400 font-semibold mb-1">{{ $group->mata_pelajaran }}</p>
                            <p class="text-xs text-gray-400 mb-3">{{ $group->deskripsi ?? '-' }}</p>
                            <div class="border-t pt-2 mt-2">
                                <p class="text-xs text-gray-400">
                                    Diarsipkan: {{ \Carbon\Carbon::parse($group->archived_at)->format('d M Y') }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</x-app-layout>