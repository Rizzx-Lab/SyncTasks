<x-app-layout>
    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- Welcome + Tombol --}}
        <div class="flex justify-between items-center mb-8">
            <div>
                <h3 class="text-2xl font-bold text-gray-800">Selamat datang, {{ auth()->user()->name }}.</h3>
                <p class="text-sm text-gray-400 mt-1">Kelola tugas kelompokmu dari sini.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('groups.create') }}"
                   class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition duration-200">
                    + Buat Kelompok
                </a>
                <a href="{{ route('groups.joinForm') }}"
                   class="bg-white hover:bg-gray-50 text-indigo-600 border border-indigo-300 text-sm font-semibold px-4 py-2 rounded-lg shadow-sm transition duration-200">
                    + Gabung Kelompok
                </a>
            </div>
        </div>

        {{-- List Kelompok --}}
        <h4 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-4">Kelompokku</h4>

        @php
            $myGroups = auth()->user()->groupMembers()->with('group')->get();
        @endphp

        @if($myGroups->isEmpty())
            <div class="bg-white border-2 border-dashed border-gray-200 p-12 rounded-xl text-center text-gray-400">
                <p class="font-semibold text-gray-500 mb-1">Belum ada kelompok</p>
                <p class="text-sm">Buat kelompok baru atau gabung dengan kode dari ketuamu.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($myGroups as $member)
                    <a href="{{ route('groups.show', $member->group) }}"
                       class="bg-white p-5 rounded-xl shadow-sm hover:shadow-md transition duration-200 border border-gray-100 block">

                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <h4 class="font-bold text-gray-800">{{ $member->group->nama_kelompok }}</h4>
                                <p class="text-indigo-500 text-sm">{{ $member->group->mata_pelajaran }}</p>
                            </div>
                            <span class="text-xs px-2 py-1 rounded-full font-semibold
                                {{ $member->role === 'ketua' ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $member->role === 'ketua' ? 'Ketua' : 'Anggota' }}
                            </span>
                        </div>

                        @if($member->group->deskripsi)
                            <p class="text-gray-400 text-xs mb-3">{{ Str::limit($member->group->deskripsi, 60) }}</p>
                        @endif

                        <div class="border-t pt-3 flex justify-between items-center">
                            <span class="text-xs text-gray-400">Kode Kelompok</span>
                            <span class="font-mono font-bold text-indigo-600 tracking-widest text-sm">{{ $member->group->kode_unik }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif

    </div>
</x-app-layout>