<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $group->nama_kelompok }}
        </h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Kolom Kiri --}}
            <div class="lg:col-span-1 space-y-4">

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
                        <div class="bg-indigo-50 rounded-lg p-3 text-center">
                            <p class="text-xs text-indigo-400 uppercase tracking-wide mb-1">Kode Kelompok</p>
                            <p class="font-mono font-bold text-indigo-600 text-2xl tracking-widest">{{ $group->kode_unik }}</p>
                            <p class="text-xs text-gray-400 mt-1">Share ke anggotamu</p>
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

                {{-- Hapus Kelompok --}}
                @if($myRole === 'ketua')
                    <form method="POST" action="{{ route('groups.destroy', $group) }}"
                        onsubmit="return confirm('Yakin hapus kelompok ini? Semua tugas akan ikut terhapus!')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="w-full bg-red-500 hover:bg-red-600 text-white font-semibold px-4 py-2.5 rounded-xl shadow transition duration-200 text-sm">
                            Hapus Kelompok
                        </button>
                    </form>
                @endif

            </div>

            {{-- Kolom Kanan: Tugas --}}
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow p-5 border border-gray-100">

                    <div class="flex justify-between items-center mb-5 border-b pb-3">
                        <h3 class="font-bold text-lg text-gray-800">Daftar Tugas</h3>
                        @if($myRole === 'ketua')
                            <a href="{{ route('tasks.create', $group) }}"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2 rounded-lg text-sm shadow transition duration-200">
                                + Tambah Tugas
                            </a>
                        @endif
                    </div>

                    @if($tasks->isEmpty())
                        <div class="text-center py-12 text-gray-400">
                            <p class="font-semibold text-gray-500">Belum ada tugas</p>
                            @if($myRole === 'ketua')
                                <p class="text-sm mt-1">Klik tombol Tambah Tugas untuk mulai assign tugas.</p>
                            @else
                                <p class="text-sm mt-1">Tunggu ketua assign tugas untukmu.</p>
                            @endif
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach($tasks as $task)
                                <div class="border border-gray-200 rounded-xl p-4 hover:shadow-md transition duration-200">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1">
                                            <h4 class="font-bold text-gray-800">{{ $task->judul }}</h4>
                                            <p class="text-sm text-gray-500 mt-1">
                                                {{ $task->assignedTo->name }}
                                                &nbsp;·&nbsp;
                                                Deadline: {{ \Carbon\Carbon::parse($task->deadline)->format('d M Y') }}
                                            </p>
                                            @if($task->deskripsi)
                                                <p class="text-sm text-gray-600 mt-1">{{ $task->deskripsi }}</p>
                                            @endif

                                            {{-- Info File --}}
                                            @if($task->file_path)
                                                <div class="mt-2 flex items-center gap-2">
                                                    <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-semibold">
                                                        File dikirim
                                                    </span>
                                                    <span class="text-xs text-gray-400">{{ $task->file_name }}</span>
                                                    @if($myRole === 'ketua')
                                                        <a href="{{ route('tasks.download', $task) }}"
                                                            class="text-xs bg-indigo-600 text-white px-2 py-0.5 rounded-full hover:bg-indigo-700 transition">
                                                            Download
                                                        </a>
                                                    @endif
                                                </div>
                                            @else
                                                <div class="mt-2">
                                                    <span class="text-xs bg-gray-100 text-gray-400 px-2 py-0.5 rounded-full">
                                                        Belum ada file
                                                    </span>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="flex flex-col items-end gap-2 ml-4">
                                            <span class="text-xs px-3 py-1 rounded-full font-semibold
                                                {{ $task->status === 'selesai' ? 'bg-green-100 text-green-700' :
                                                   ($task->status === 'proses' ? 'bg-yellow-100 text-yellow-700' :
                                                   'bg-red-100 text-red-700') }}">
                                                {{ $task->status === 'selesai' ? 'Selesai' :
                                                   ($task->status === 'proses' ? 'Proses' : 'Belum') }}
                                            </span>

                                            @if($myRole === 'ketua' || $task->user_id === auth()->id())
                                                <a href="{{ route('tasks.edit', $task) }}"
                                                    class="text-xs bg-indigo-50 text-indigo-700 hover:bg-indigo-100 px-3 py-1 rounded-lg transition">
                                                    Edit
                                                </a>
                                            @endif

                                            @if($myRole === 'ketua')
                                                <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                                                    onsubmit="return confirm('Yakin hapus tugas ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="text-xs bg-red-50 text-red-700 hover:bg-red-100 px-3 py-1 rounded-lg transition">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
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