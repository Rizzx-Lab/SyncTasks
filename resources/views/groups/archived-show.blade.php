<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $group->nama_kelompok }} <span class="text-gray-400 text-base font-normal">(Diarsipkan)</span>
        </h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">

        {{-- Banner Arsip --}}
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl px-5 py-3 mb-6 flex justify-between items-center">
            <div>
                <p class="text-sm font-semibold text-yellow-700">Kelompok ini sudah diarsipkan</p>
                <p class="text-xs text-yellow-500 mt-0.5">
                    Diarsipkan pada {{ \Carbon\Carbon::parse($group->archived_at)->format('d M Y, H:i') }}
                </p>
            </div>
            <span class="text-xs bg-yellow-200 text-yellow-700 font-bold px-3 py-1 rounded-full">Read Only</span>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 24px;">

            {{-- Kolom Kiri --}}
            <div style="display: flex; flex-direction: column; gap: 16px;">

                {{-- Info Kelompok --}}
                <div class="bg-white rounded-xl shadow p-5 border border-gray-100">
                    <h3 class="font-bold text-lg text-gray-800 mb-4 border-b pb-2">Info Kelompok</h3>
                    <div class="space-y-3">
                        <div>
                            <p class="text-xs text-gray-400 uppercase tracking-wide">Mata Pelajaran</p>
                            <p class="font-semibold text-gray-700">{{ $group->mata_pelajaran }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 uppercase tracking-wide">Deskripsi</p>
                            <p class="font-semibold text-gray-700">{{ $group->deskripsi ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 uppercase tracking-wide">Ketua</p>
                            <p class="font-semibold text-gray-700">{{ $group->ketua->name }}</p>
                        </div>
                    </div>
                </div>

                {{-- Anggota --}}
                <div class="bg-white rounded-xl shadow p-5 border border-gray-100">
                    <h3 class="font-bold text-lg text-gray-800 mb-4 border-b pb-2">Anggota ({{ $members->count() }})</h3>
                    <div class="space-y-2">
                        @foreach($members as $member)
                            <div class="flex justify-between items-center py-2 border-b last:border-0">
                                <span class="text-gray-700 text-sm">{{ $member->user->name }}</span>
                                <span class="text-xs px-2 py-1 rounded-full font-semibold
                                    {{ $member->role === 'ketua' ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-500' }}">
                                    {{ $member->role === 'ketua' ? 'Ketua' : 'Anggota' }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Hapus Permanen (ketua) --}}
                @if($myRole === 'ketua')
                    <form method="POST" action="{{ route('groups.destroy', $group) }}"
                        onsubmit="return confirm('Yakin hapus permanen kelompok ini? Semua data tugas akan ikut terhapus!')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="w-full bg-red-500 hover:bg-red-600 text-white font-semibold px-4 py-2.5 rounded-xl shadow transition duration-200 text-sm">
                            Hapus Permanen
                        </button>
                    </form>
                @endif

            </div>

            {{-- Kolom Kanan: Tugas --}}
            <div>
                <div class="bg-white rounded-xl shadow p-5 border border-gray-100">
                    <div class="flex justify-between items-center mb-5 border-b pb-3">
                        <div>
                            <h3 class="font-bold text-lg text-gray-800">Rekap Tugas</h3>
                            @if($tasks->count() > 0)
                                @php
                                    $selesai = $tasks->where('status', 'selesai')->count();
                                    $total   = $tasks->count();
                                    $persen  = round(($selesai / $total) * 100);
                                @endphp
                                <p class="text-xs text-gray-400 mt-0.5">{{ $selesai }}/{{ $total }} tugas selesai</p>
                                <div style="background: #e5e7eb; border-radius: 999px; height: 6px; width: 200px; margin-top: 6px;">
                                    <div style="background: #4f46e5; border-radius: 999px; height: 6px; width: {{ $persen }}%;"></div>
                                </div>
                            @endif
                        </div>
                    </div>

                    @if($tasks->isEmpty())
                        <div class="text-center py-12 text-gray-400">
                            <p class="font-semibold text-gray-500">Tidak ada tugas</p>
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach($tasks as $task)
                                <div class="border border-gray-200 rounded-xl p-4">
                                    <div class="flex justify-between items-start mb-3">
                                        <div>
                                            <h4 class="font-bold text-gray-800">{{ $task->judul }}</h4>
                                            <p class="text-xs text-gray-400 mt-0.5">
                                                Deadline: {{ \Carbon\Carbon::parse($task->deadline)->format('d M Y') }}
                                            </p>
                                            @if($task->deskripsi)
                                                <p class="text-sm text-gray-500 mt-1">{{ $task->deskripsi }}</p>
                                            @endif
                                        </div>
                                        <span class="text-xs px-3 py-1 rounded-full font-semibold shrink-0 ml-4
                                            {{ $task->status === 'selesai' ? 'bg-green-100 text-green-700' :
                                               ($task->status === 'menunggu' ? 'bg-blue-100 text-blue-700' :
                                               ($task->status === 'proses' ? 'bg-yellow-100 text-yellow-700' :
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
                                                                {{ $taskMember->status === 'selesai' ? 'bg-green-100 text-green-700' :
                                                                   ($taskMember->status === 'menunggu' ? 'bg-blue-100 text-blue-700' :
                                                                   ($taskMember->status === 'proses' ? 'bg-yellow-100 text-yellow-700' :
                                                                   'bg-red-100 text-red-700')) }}">
                                                                {{ $taskMember->status === 'selesai' ? 'Selesai' :
                                                                   ($taskMember->status === 'menunggu' ? 'Menunggu ACC' :
                                                                   ($taskMember->status === 'proses' ? 'Proses' : 'Belum')) }}
                                                            </span>
                                                        </div>
                                                        @if($taskMember->catatan)
                                                            <p class="text-xs text-gray-400 italic mb-1">"{{ $taskMember->catatan }}"</p>
                                                        @endif
                                                        @if($taskMember->file_path)
                                                            <p class="text-xs text-green-600">{{ $taskMember->file_name }}</p>
                                                        @else
                                                            <p class="text-xs text-gray-400">Tidak ada file</p>
                                                        @endif
                                                    </div>
                                                    @if($taskMember->file_path)
                                                        <a href="{{ route('tasks.download', [$task, $taskMember->user_id]) }}"
                                                            class="text-xs bg-indigo-600 text-white px-2 py-1 rounded-lg hover:bg-indigo-700 transition shrink-0 ml-3">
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
            <a href="{{ route('dashboard') }}" class="text-indigo-500 hover:underline text-sm">← Kembali ke Dashboard</a>
        </div>

    </div>
</x-app-layout>