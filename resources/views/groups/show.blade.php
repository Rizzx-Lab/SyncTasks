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

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 24px; align-items: start;">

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

                {{-- Arsipkan & Hapus Kelompok --}}
                @if($myRole === 'ketua')
                    <form method="POST" action="{{ route('groups.archive', $group) }}"
                        onsubmit="return confirm('Yakin arsipkan kelompok ini? Kelompok tidak akan bisa digunakan lagi tapi data tetap tersimpan.')">
                        @csrf
                        <button type="submit"
                            class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-semibold px-4 py-2.5 rounded-xl shadow transition duration-200 text-sm mb-2">
                            Arsipkan Kelompok
                        </button>
                    </form>
                    <form method="POST" action="{{ route('groups.destroy', $group) }}"
                        onsubmit="return confirm('Yakin hapus permanen kelompok ini? Semua tugas akan ikut terhapus!')">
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
                <div class="bg-white rounded-xl shadow border border-gray-100" style="display: flex; flex-direction: column;">

                    {{-- Header --}}
                    <div class="p-5 border-b">
                        <div class="flex justify-between items-center mb-3">
                            <div>
                                <h3 class="font-bold text-lg text-gray-800">Daftar Tugas</h3>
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
                            @if($myRole === 'ketua')
                                <a href="{{ route('tasks.create', $group) }}"
                                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2 rounded-lg text-sm shadow transition duration-200">
                                    + Tambah Tugas
                                </a>
                            @endif
                        </div>

                        {{-- FILTER & SEARCH --}}
                        @if($tasks->isNotEmpty())
                            <div style="display: flex; gap: 10px;">
                                <input type="text" id="search-input" placeholder="Cari tugas atau nama anggota..."
                                    style="flex: 1; border: 1px solid #e5e7eb; border-radius: 8px; padding: 8px 12px; font-size: 13px; outline: none;"
                                    oninput="filterTasks()">
                                <select id="filter-status" onchange="filterTasks()"
                                    style="border: 1px solid #e5e7eb; border-radius: 8px; padding: 8px 12px; font-size: 13px; outline: none; background: white; cursor: pointer;">
                                    <option value="">Semua Status</option>
                                    <option value="belum">Belum</option>
                                    <option value="proses">Proses</option>
                                    <option value="menunggu">Menunggu ACC</option>
                                    <option value="selesai">Selesai</option>
                                </select>
                            </div>
                        @endif
                    </div>

                    {{-- Body Tugas (scrollable) --}}
                    <div style="overflow-y: auto; max-height: 520px; padding: 20px;">

                        <p id="no-result" style="display: none; text-align: center; color: #9ca3af; font-size: 13px; padding: 24px 0;">
                            Tidak ada tugas yang cocok.
                        </p>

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
                            <div id="task-list" class="space-y-4">
                                @foreach($tasks as $task)
                                    <div class="task-item border border-gray-200 rounded-xl p-4 hover:shadow-md transition duration-200"
                                        data-judul="{{ strtolower($task->judul) }}"
                                        data-status="{{ $task->status }}"
                                        data-anggota="{{ strtolower($task->members->pluck('user.name')->implode(' ')) }}">

                                        {{-- Header Tugas --}}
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

                                            {{-- Status Tugas Keseluruhan --}}
                                            <div class="flex flex-col items-end gap-2 ml-4 shrink-0">
                                                <span class="text-xs px-3 py-1 rounded-full font-semibold
                                                    {{ $task->status === 'selesai' ? 'bg-green-100 text-green-700' :
                                                       ($task->status === 'menunggu' ? 'bg-blue-100 text-blue-700' :
                                                       ($task->status === 'proses' ? 'bg-yellow-100 text-yellow-700' :
                                                       'bg-red-100 text-red-700')) }}">
                                                    {{ $task->status === 'selesai' ? 'Selesai' :
                                                       ($task->status === 'menunggu' ? 'Ada yang Menunggu ACC' :
                                                       ($task->status === 'proses' ? 'Proses' : 'Belum')) }}
                                                </span>

                                                {{-- Tombol Edit (ketua) --}}
                                                @if($myRole === 'ketua')
                                                    <a href="{{ route('tasks.edit', $task) }}"
                                                        class="text-xs bg-indigo-50 text-indigo-700 hover:bg-indigo-100 px-3 py-1 rounded-lg transition">
                                                        Edit
                                                    </a>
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

                                        {{-- Daftar Anggota Per Tugas --}}
                                        <div class="space-y-2">
                                            @foreach($task->members as $taskMember)
                                                <div class="bg-gray-50 rounded-lg p-3">
                                                    <div class="flex justify-between items-start">
                                                        <div class="flex-1">

                                                            {{-- Nama & Status Per Anggota --}}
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

                                                            {{-- Catatan --}}
                                                            @if($taskMember->catatan)
                                                                <p class="text-xs text-gray-400 italic mb-1">"{{ $taskMember->catatan }}"</p>
                                                            @endif

                                                            {{-- File --}}
                                                            @if($taskMember->file_path)
                                                                <p class="text-xs text-green-600">{{ $taskMember->file_name }}</p>
                                                            @else
                                                                <p class="text-xs text-gray-400">Belum upload file</p>
                                                            @endif

                                                        </div>

                                                        {{-- Aksi Per Anggota --}}
                                                        <div class="flex flex-col items-end gap-1 ml-3 shrink-0">

                                                            {{-- Download (ketua) --}}
                                                            @if($myRole === 'ketua' && $taskMember->file_path)
                                                                <a href="{{ route('tasks.download', [$task, $taskMember->user_id]) }}"
                                                                    class="text-xs bg-indigo-600 text-white px-2 py-1 rounded-lg hover:bg-indigo-700 transition">
                                                                    Download
                                                                </a>
                                                            @endif

                                                            {{-- ACC & Tolak (ketua, saat menunggu) --}}
                                                            @if($myRole === 'ketua' && $taskMember->status === 'menunggu')
                                                                <form method="POST" action="{{ route('tasks.acc', [$task, $taskMember->user_id]) }}">
                                                                    @csrf
                                                                    <button type="submit"
                                                                        class="text-xs bg-green-600 text-white px-2 py-1 rounded-lg hover:bg-green-700 transition">
                                                                        ACC
                                                                    </button>
                                                                </form>
                                                                <form method="POST" action="{{ route('tasks.tolak', [$task, $taskMember->user_id]) }}"
                                                                    onsubmit="return confirm('Yakin tolak tugas ini?')">
                                                                    @csrf
                                                                    <button type="submit"
                                                                        class="text-xs bg-red-50 text-red-700 px-2 py-1 rounded-lg hover:bg-red-100 transition">
                                                                        Tolak
                                                                    </button>
                                                                </form>
                                                            @endif

                                                            {{-- Upload (anggota yang bersangkutan) --}}
                                                            @if($myRole !== 'ketua' && $taskMember->user_id === auth()->id())
                                                                <a href="{{ route('tasks.edit', $task) }}"
                                                                    class="text-xs bg-indigo-50 text-indigo-700 hover:bg-indigo-100 px-2 py-1 rounded-lg transition">
                                                                    Upload
                                                                </a>
                                                            @endif

                                                        </div>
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

        </div>

        {{-- ROOM CHAT --}}
        <div class="bg-white rounded-xl shadow border border-gray-100 mt-6">
            <div class="p-5 border-b">
                <h3 class="font-bold text-lg text-gray-800">Room Chat</h3>
                <p class="text-xs text-gray-400 mt-0.5">Chat khusus anggota kelompok ini</p>
            </div>

            {{-- Area Pesan --}}
            <div id="chat-box" style="height: 320px; overflow-y: auto; padding: 16px; display: flex; flex-direction: column; gap: 10px;">
                <p class="text-xs text-gray-400 text-center" id="chat-loading">Memuat pesan...</p>
            </div>

            {{-- Form Kirim Pesan --}}
            <div class="p-4 border-t">
                <div style="display: flex; gap: 10px;">
                    <input type="text" id="chat-input" placeholder="Ketik pesan..."
                        style="flex: 1; border: 1px solid #e5e7eb; border-radius: 8px; padding: 8px 12px; font-size: 13px; outline: none;"
                        onkeydown="if(event.key==='Enter') sendMessage()">
                    <button onclick="sendMessage()"
                        style="background: #4f46e5; color: white; font-size: 13px; font-weight: 600; padding: 8px 20px; border-radius: 8px; border: none; cursor: pointer;">
                        Kirim
                    </button>
                </div>
            </div>
        </div>

        <div class="mt-6">
            <a href="{{ route('dashboard') }}" class="text-indigo-500 hover:underline text-sm">← Kembali ke Dashboard</a>
        </div>

    </div>

    <script>
        // ================================================
        // FILTER & SEARCH TUGAS
        // ================================================
        function filterTasks() {
            const search   = document.getElementById('search-input').value.toLowerCase();
            const status   = document.getElementById('filter-status').value;
            const items    = document.querySelectorAll('.task-item');
            const noResult = document.getElementById('no-result');
            let visible    = 0;

            items.forEach(item => {
                const judul   = item.dataset.judul;
                const st      = item.dataset.status;
                const anggota = item.dataset.anggota;

                const matchSearch = judul.includes(search) || anggota.includes(search);
                const matchStatus = status === '' || st === status;

                if (matchSearch && matchStatus) {
                    item.style.display = 'block';
                    visible++;
                } else {
                    item.style.display = 'none';
                }
            });

            noResult.style.display = visible === 0 ? 'block' : 'none';
        }

        // ================================================
        // ROOM CHAT
        // ================================================
        const fetchUrl = '{{ route('messages.fetch', $group) }}';
        const storeUrl = '{{ route('messages.store', $group) }}';
        const csrf     = '{{ csrf_token() }}';
        let lastId     = 0;

        function renderMessage(msg) {
            const isMe = msg.is_me;
            const div  = document.createElement('div');
            div.style.cssText = `display: flex; flex-direction: column; align-items: ${isMe ? 'flex-end' : 'flex-start'};`;
            div.innerHTML = `
                <p style="font-size: 11px; color: #9ca3af; margin-bottom: 3px;">${isMe ? 'Kamu' : msg.name} · ${msg.time}</p>
                <div style="
                    background: ${isMe ? '#4f46e5' : '#f3f4f6'};
                    color: ${isMe ? 'white' : '#1f2937'};
                    padding: 8px 12px;
                    border-radius: ${isMe ? '12px 12px 2px 12px' : '12px 12px 12px 2px'};
                    font-size: 13px;
                    max-width: 70%;
                    word-break: break-word;
                ">${msg.pesan}</div>
            `;
            return div;
        }

        async function fetchMessages() {
            try {
                const res  = await fetch(fetchUrl);
                const data = await res.json();
                const box  = document.getElementById('chat-box');
                const newMessages = data.filter(m => m.id > lastId);

                if (newMessages.length > 0) {
                    const loading = document.getElementById('chat-loading');
                    if (loading) loading.remove();

                    newMessages.forEach(msg => {
                        box.appendChild(renderMessage(msg));
                        lastId = msg.id;
                    });

                    box.scrollTop = box.scrollHeight;

                } else if (data.length === 0 && lastId === 0) {
                    const loading = document.getElementById('chat-loading');
                    if (loading) loading.textContent = 'Belum ada pesan. Mulai chat sekarang!';
                }
            } catch (e) {
                console.error('Gagal fetch pesan:', e);
            }
        }

        async function sendMessage() {
            const input = document.getElementById('chat-input');
            const pesan = input.value.trim();

            if (!pesan) return;

            input.value = '';

            try {
                await fetch(storeUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                    body: JSON.stringify({ pesan }),
                });

                fetchMessages();
            } catch (e) {
                console.error('Gagal kirim pesan:', e);
            }
        }

        fetchMessages();
        setInterval(fetchMessages, 5000);
    </script>

</x-app-layout>