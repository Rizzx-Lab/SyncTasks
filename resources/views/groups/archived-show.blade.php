<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $group->nama_kelompok }} <span class="text-gray-400 text-base font-normal">(Diarsipkan)</span>
        </h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">

        {{-- Banner Arsip --}}
        <div class="bg-amber-50 border border-amber-200 rounded-xl px-5 py-3 mb-6 flex justify-between items-center">
            <div>
                <p class="text-sm font-semibold text-amber-800">Kelompok ini sudah diarsipkan</p>
                <p class="text-xs text-amber-600 mt-0.5">
                    Diarsipkan pada {{ \Carbon\Carbon::parse($group->archived_at)->format('d M Y, H:i') }}
                </p>
            </div>
            <span class="text-xs bg-amber-200 text-amber-800 font-semibold px-3 py-1 rounded-full">Read Only</span>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-xl text-sm mb-6">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

            {{-- Kolom Kiri --}}
            <div class="space-y-5">

                {{-- Info Kelompok --}}
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100">
                        <h3 class="font-bold text-gray-800">Info Kelompok</h3>
                    </div>
                    <div class="p-5 space-y-4">
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Mata Pelajaran</p>
                            <p class="font-semibold text-gray-700">{{ $group->mata_pelajaran }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Deskripsi</p>
                            <p class="text-gray-600">{{ $group->deskripsi ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Ketua</p>
                            <p class="font-semibold text-gray-700">{{ $group->ketua->name }}</p>
                        </div>
                    </div>
                </div>

                {{-- Anggota --}}
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100">
                        <h3 class="font-bold text-gray-800">Anggota ({{ $members->count() }})</h3>
                    </div>
                    <div class="p-4 space-y-2">
                        @foreach($members as $member)
                            <div class="flex justify-between items-center p-2">
                                <span class="text-sm text-gray-700">{{ $member->user->name }}</span>
                                <span class="text-xs px-2.5 py-1 rounded-lg font-semibold
                                    {{ $member->role === 'ketua' ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-200 text-gray-600' }}">
                                    {{ $member->role === 'ketua' ? 'Ketua' : 'Anggota' }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Hapus Permanen (ketua) --}}
                @if($myRole === 'ketua')
                    <form method="POST" action="{{ route('groups.destroy', $group) }}"
                        onsubmit="return confirm('Yakin hapus permanen? Semua data akan ikut terhapus!')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="w-full bg-red-500 hover:bg-red-600 text-white font-semibold px-4 py-2.5 rounded-xl shadow-sm hover:shadow-md transition-all duration-200 text-sm">
                            Hapus Permanen
                        </button>
                    </form>
                @endif

            </div>

            {{-- Kolom Kanan: Tugas --}}
            <div class="lg:col-span-2">

                <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100">
                        <h3 class="font-bold text-gray-800">Rekap Tugas</h3>
                        @if($tasks->count() > 0)
                            @php
                                $selesai = $tasks->where('status', 'selesai')->count();
                                $total   = $tasks->count();
                                $persen  = round(($selesai / $total) * 100);
                            @endphp
                            <p class="text-xs text-gray-500 mt-1">{{ $selesai }}/{{ $total }} tugas selesai</p>
                            <div class="mt-2">
                                <div class="bg-gray-200 rounded-full h-2 w-40">
                                    <div class="bg-indigo-600 h-2 rounded-full" style="width: {{ $persen }}%;"></div>
                                </div>
                            </div>
                        @endif
                    </div>

                    @if($tasks->isEmpty())
                        <div class="text-center py-12 px-8">
                            <p class="font-semibold text-gray-500">Tidak ada tugas</p>
                        </div>
                    @else
                        <div class="p-5 space-y-4">
                            @foreach($tasks as $task)
                                <div class="border border-gray-200 rounded-xl p-4">
                                    <div class="flex flex-col sm:flex-row justify-between items-start gap-3 mb-3">
                                        <div class="flex-1">
                                            <h4 class="font-bold text-gray-800">{{ $task->judul }}</h4>
                                            <p class="text-xs text-gray-500 mt-1">
                                                Deadline: {{ \Carbon\Carbon::parse($task->deadline)->format('d M Y') }}
                                            </p>
                                            @if($task->deskripsi)
                                                <p class="text-sm text-gray-500 mt-1">{{ $task->deskripsi }}</p>
                                            @endif
                                        </div>
                                        <span class="text-xs px-3 py-1 rounded-full font-semibold shrink-0
                                            {{ $task->status === 'selesai' ? 'bg-emerald-100 text-emerald-700' :
                                               ($task->status === 'menunggu' ? 'bg-blue-100 text-blue-700' :
                                               ($task->status === 'proses' ? 'bg-amber-100 text-amber-700' :
                                               'bg-red-100 text-red-700')) }}">
                                            {{ $task->status === 'selesai' ? 'Selesai' :
                                               ($task->status === 'menunggu' ? 'Menunggu ACC' :
                                               ($task->status === 'proses' ? 'Proses' : 'Belum')) }}
                                        </span>
                                    </div>

                                    {{-- Daftar Anggota --}}
                                    <div class="space-y-2">
                                        @foreach($task->members as $taskMember)
                                            <div class="bg-gray-50 rounded-lg p-3">
                                                <div class="flex justify-between items-start">
                                                    <div class="flex-1">
                                                        <div class="flex items-center gap-2 mb-1">
                                                            <p class="text-xs font-semibold text-gray-700">{{ $taskMember->user->name }}</p>
                                                            <span class="text-xs px-2 py-0.5 rounded-full font-semibold
                                                                {{ $taskMember->status === 'selesai' ? 'bg-emerald-100 text-emerald-700' :
                                                                   ($taskMember->status === 'menunggu' ? 'bg-blue-100 text-blue-700' :
                                                                   ($taskMember->status === 'proses' ? 'bg-amber-100 text-amber-700' :
                                                                   'bg-red-100 text-red-700')) }}">
                                                                {{ $taskMember->status === 'selesai' ? 'Selesai' :
                                                                   ($taskMember->status === 'menunggu' ? 'Menunggu' :
                                                                   ($taskMember->status === 'proses' ? 'Proses' : 'Belum')) }}
                                                            </span>
                                                        </div>
                                                        @if($taskMember->catatan)
                                                            <p class="text-xs text-gray-400 italic">"{{ $taskMember->catatan }}"</p>
                                                        @endif
                                                        @if($taskMember->file_path)
                                                            <p class="text-xs text-emerald-600 font-medium mt-1">{{ $taskMember->file_name }}</p>
                                                        @else
                                                            <p class="text-xs text-gray-400">Tidak ada file</p>
                                                        @endif
                                                    </div>
                                                    @if($taskMember->file_path)
                                                        <a href="{{ route('tasks.download', [$task, $taskMember->user_id]) }}"
                                                            class="text-xs bg-indigo-600 text-white px-3 py-1 rounded-lg hover:bg-indigo-700 transition-colors shrink-0 ml-3">
                                                            Download
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

            </div>

        </div>

        <div class="mt-6">
            <a href="{{ route('dashboard') }}" class="text-indigo-600 hover:text-indigo-700 text-sm">← Kembali ke Dashboard</a>
        </div>

    </div>
</x-app-layout>
