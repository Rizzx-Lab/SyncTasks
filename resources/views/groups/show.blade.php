<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('dashboard') }}" class="text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $group->nama_kelompok }}
            </h2>
        </div>
    </x-slot>

    {{-- Alpine.js Confirmation Modal Component --}}
    <div x-data="{
        confirmOpen: false,
        confirmType: '',
        selectedTaskId: null,
        openArchiveModal() {
            this.confirmType = 'archive';
            this.confirmOpen = true;
        },
        openDeleteGroupModal() {
            this.confirmType = 'deleteGroup';
            this.confirmOpen = true;
        },
        openDeleteTaskModal(taskId) {
            this.confirmType = 'deleteTask';
            this.selectedTaskId = taskId;
            this.confirmOpen = true;
        },
        closeModal() {
            this.confirmOpen = false;
            this.confirmType = '';
            this.selectedTaskId = null;
        },
        submitForm() {
            const form = document.getElementById('confirm-form');
            if (form) form.submit();
        }
    }" x-init="
        $watch('confirmOpen', value => {
            if (value) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = '';
            }
        });
    ">

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-xl text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-xl text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

            {{-- Kolom Kiri: Info + Anggota --}}
            <div class="space-y-5">

                {{-- Info Kelompok --}}
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100">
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

                        {{-- Kode Kelompok Box --}}
                        <div class="bg-indigo-600 rounded-xl p-4 text-center relative">
                            <button type="button" onclick="copyCode('{{ $group->kode_unik }}')"
                                class="absolute top-2 right-2 bg-transparent hover:bg-white/20 text-white p-1.5 rounded-lg transition-colors"
                                title="Salin kode">
                                <svg id="copy-btn-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184"/>
                                </svg>
                            </button>
                            <p class="text-xs text-indigo-200 uppercase tracking-wide mb-1">Kode Kelompok</p>
                            <p class="font-mono font-bold text-white text-2xl tracking-widest">{{ $group->kode_unik }}</p>
                            <p class="text-xs text-indigo-200 mt-1">Share ke anggotamu</p>
                        </div>
                    </div>
                </div>

                {{-- Anggota --}}
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <div class="flex items-center justify-between">
                            <h3 class="font-bold text-gray-800">Anggota</h3>
                            <span class="bg-indigo-100 text-indigo-700 text-xs font-bold px-2.5 py-1 rounded-full">
                                {{ $members->count() }}
                            </span>
                        </div>
                    </div>
                    <div class="p-4 space-y-2">
                        @foreach($members as $member)
                            <div class="flex items-center justify-between p-2">
                                <span class="text-sm text-gray-700">{{ $member->user->name }}</span>
                                <span class="text-xs px-2.5 py-1 rounded-lg font-semibold
                                    {{ $member->role === 'ketua' ? 'bg-indigo-100 text-indigo-700' : 'bg-purple-100 text-purple-700' }}">
                                    {{ $member->role === 'ketua' ? 'Ketua' : 'Anggota' }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Arsipkan & Hapus Kelompok --}}
                @if($myRole === 'ketua')
                    <div class="space-y-2">
                        <button type="button" @click="openArchiveModal()"
                            class="w-full bg-amber-500 hover:bg-amber-600 text-white font-semibold px-4 py-2.5 rounded-xl shadow-sm hover:shadow-md transition-all duration-200 text-sm">
                            Arsipkan Kelompok
                        </button>
                        <button type="button" @click="openDeleteGroupModal()"
                            class="w-full bg-red-500 hover:bg-red-600 text-white font-semibold px-4 py-2.5 rounded-xl shadow-sm hover:shadow-md transition-all duration-200 text-sm">
                            Hapus Permanen
                        </button>
                    </div>
                @endif

            </div>

            {{-- Kolom Kanan: Tugas --}}
            <div class="lg:col-span-2">

                {{-- DAFTAR TUGAS CARD --}}
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">

                    {{-- Header --}}
                    <div class="p-5 border-b border-gray-100">
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4">
                            <div>
                                <h3 class="font-bold text-gray-800">Daftar Tugas</h3>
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
                            @if($myRole === 'ketua')
                                <button type="button" onclick="openCreateTaskModal()"
                                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2.5 rounded-xl shadow-sm hover:shadow-md transition-all duration-200 text-sm whitespace-nowrap">
                                    + Tambah Tugas
                                </button>
                            @endif
                        </div>

                        {{-- FILTER & SEARCH --}}
                        @if($tasks->isNotEmpty())
                            <div class="flex flex-col sm:flex-row gap-2">
                                <input type="text" id="search-input" placeholder="Cari tugas..."
                                    class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                    oninput="filterTasks()">
                                <select id="filter-status" onchange="filterTasks()"
                                    class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-white">
                                    <option value="">Semua</option>
                                    <option value="belum">Belum</option>
                                    <option value="proses">Proses</option>
                                    <option value="menunggu">Menunggu</option>
                                    <option value="selesai">Selesai</option>
                                </select>
                            </div>
                        @endif
                    </div>

                    {{-- Body Tugas --}}
                    <div class="overflow-y-auto" style="max-height: 480px;">

                        <p id="no-result" style="display: none; text-align: center; color: #9ca3af; font-size: 13px; padding: 32px 0;">
                            Tidak ada tugas yang cocok.
                        </p>

                        @if($tasks->isEmpty())
                            <div class="text-center py-12 px-8">
                                <p class="font-semibold text-gray-500">Belum ada tugas</p>
                                @if($myRole === 'ketua')
                                    <p class="text-sm text-gray-400 mt-1">Klik tombol Tambah Tugas untuk mulai.</p>
                                @else
                                    <p class="text-sm text-gray-400 mt-1">Tunggu ketua assign tugas.</p>
                                @endif
                            </div>
                        @else
                            <div id="task-list" class="p-5 space-y-4">
                                @foreach($tasks as $task)
                                    <div class="task-item border border-gray-200 rounded-xl p-4 hover:shadow-sm transition-shadow duration-200"
                                        data-task-id="{{ $task->id }}"
                                        data-anggota-ids="{{ json_encode($task->members->pluck('user.id')->toArray()) }}"
                                        data-judul="{{ strtolower($task->judul) }}"
                                        data-status="{{ $task->status }}"
                                        data-anggota="{{ strtolower($task->members->pluck('user.name')->implode(' ')) }}">

                                        {{-- Header Tugas --}}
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

                                            {{-- Status & Actions --}}
                                            <div class="flex items-center gap-2 shrink-0">
                                                <span class="text-xs px-3 py-1 rounded-full font-semibold
                                                    {{ $task->status === 'selesai' ? 'bg-emerald-100 text-emerald-700' :
                                                       ($task->status === 'menunggu' ? 'bg-blue-100 text-blue-700' :
                                                       ($task->status === 'proses' ? 'bg-amber-100 text-amber-700' :
                                                       'bg-red-100 text-red-700')) }}">
                                                    {{ $task->status === 'selesai' ? 'Selesai' :
                                                       ($task->status === 'menunggu' ? 'Menunggu ACC' :
                                                       ($task->status === 'proses' ? 'Proses' : 'Belum')) }}
                                                </span>

                                                @if($myRole === 'ketua')
                                                    <button type="button" onclick="openEditTaskModal({{ $task->id }}, '{{ $task->judul }}', '{{ $task->deskripsi ?? '' }}', '{{ $task->deadline }}', '{{ $task->status }}')"
                                                        class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1 rounded-lg transition-colors">
                                                        Edit
                                                    </button>
                                                    <button type="button" @click="openDeleteTaskModal({{ $task->id }})"
                                                        class="text-xs bg-red-50 hover:bg-red-100 text-red-700 px-3 py-1 rounded-lg transition-colors">
                                                        Hapus
                                                    </button>
                                                @endif
                                            </div>
                                        </div>

                                        {{-- Daftar Anggota Per Tugas --}}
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
                                                                <p class="text-xs text-gray-400">Belum upload file</p>
                                                            @endif
                                                        </div>

                                                        {{-- Aksi Per Anggota --}}
                                                        <div class="flex flex-col items-end gap-1 ml-3 shrink-0">

                                                            @if($myRole === 'ketua' && $taskMember->file_path)
                                                                <a href="{{ route('tasks.download', [$task, $taskMember->user_id]) }}"
                                                                    class="text-xs bg-indigo-600 text-white px-3 py-1 rounded-lg hover:bg-indigo-700 transition-colors">
                                                                    Download
                                                                </a>
                                                            @endif

                                                            @if($myRole === 'ketua' && $taskMember->status === 'menunggu')
                                                                <form method="POST" action="{{ route('tasks.acc', [$task, $taskMember->user_id]) }}">
                                                                    @csrf
                                                                    <button type="submit"
                                                                        class="text-xs bg-emerald-600 text-white px-3 py-1 rounded-lg hover:bg-emerald-700 transition-colors">
                                                                        ACC
                                                                    </button>
                                                                </form>
                                                                <form method="POST" action="{{ route('tasks.tolak', [$task, $taskMember->user_id]) }}"
                                                                    onsubmit="return confirm('Yakin tolak?')">
                                                                    @csrf
                                                                    <button type="submit"
                                                                        class="text-xs bg-red-50 hover:bg-red-100 text-red-700 px-3 py-1 rounded-lg transition-colors">
                                                                        Tolak
                                                                    </button>
                                                                </form>
                                                            @endif

                                                            @if($myRole !== 'ketua' && $taskMember->user_id === auth()->id())
                                                                <button type="button" onclick="openUploadModal({{ $task->id }}, {{ $taskMember->user_id }}, '{{ addslashes($task->judul) }}', '{{ $taskMember->status }}')"
                                                                    class="text-xs bg-indigo-100 hover:bg-indigo-200 text-indigo-700 px-3 py-1 rounded-lg transition-colors">
                                                                    Upload
                                                                </button>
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

    </div>

    {{-- FLOATING CHAT BUTTON --}}
    <div x-data="{ chatOpen: false }" x-init="
        setTimeout(() => {
            if ({{ $unreadCount ?? 0 }} > 0) {
                chatOpen = true;
                setTimeout(scrollChatToBottom, 200);
            }
        }, 150);
    ">
        <button type="button" @click="chatOpen = !chatOpen"
            class="fixed bottom-6 right-6 z-50 bg-indigo-600 hover:bg-indigo-700 rounded-full shadow-lg flex items-center justify-center transition-all w-14 h-14">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
            </svg>
            @if(($unreadCount ?? 0) > 0)
                <span id="chat-unread-badge" class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold">
                    {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                </span>
            @endif
        </button>

        {{-- FLOATING CHAT WINDOW --}}
        <div x-show="chatOpen" x-cloak
            @click.outside="chatOpen = false"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-2"
            class="fixed bottom-24 right-6 z-50 w-80 lg:w-80 md:w-80 max-h-[70vh] h-[480px] bg-white rounded-xl shadow-lg border border-gray-100 flex flex-col overflow-hidden">
            {{-- Header --}}
            <div class="bg-indigo-600 text-white px-4 py-3 flex items-center justify-between flex-shrink-0">
                <div class="flex-1">
                    <p class="font-semibold text-sm">{{ $group->nama_kelompok }}</p>
                    <p class="text-xs opacity-75">Room Chat</p>
                </div>
                <button type="button" @click="chatOpen = false" class="text-white hover:bg-white/20 rounded p-1.5 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                    </svg>
                </button>
            </div>

            {{-- Messages Area --}}
            <div id="chat-messages" class="flex-1 overflow-y-auto p-4 space-y-3 bg-gray-50 min-h-0">
                <p class="text-xs text-gray-400 text-center" id="chat-loading">Memuat pesan...</p>
            </div>

            {{-- Input Area --}}
            <div class="flex-shrink-0 border-t border-gray-100 p-3 bg-white">
                <form id="chat-form" action="{{ route('messages.store', $group) }}" class="flex gap-2">
                    <input type="text" name="pesan" id="chat-input" placeholder="Ketik pesan..."
                        class="flex-1 border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                        autocomplete="off" required>
                    <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors flex-shrink-0">
                        Kirim
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- MODAL: Tambah Tugas --}}
    <div id="modal-create-task" class="hidden fixed inset-0 bg-black/40 z-50 flex items-start justify-center pt-20">
        <div class="bg-white rounded-xl shadow-md max-w-lg w-full mx-4">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <h3 class="font-bold text-gray-800">Buat Tugas Baru</h3>
                <button type="button" onclick="closeCreateTaskModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <form method="POST" action="{{ route('tasks.store', $group) }}" class="p-6">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Judul Tugas</label>
                    <input type="text" name="judul" value="{{ old('judul') }}"
                        class="block w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                        placeholder="Contoh: Buat Presentasi PPT" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi <span class="text-gray-400 font-normal">(opsional)</span></label>
                    <textarea name="deskripsi" rows="2"
                        class="block w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                        placeholder="Jelaskan detail tugas ini...">{{ old('deskripsi') }}</textarea>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Deadline</label>
                    <input type="date" name="deadline" value="{{ old('deadline') }}"
                        class="block w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tugaskan ke</label>
                    <div class="border border-gray-300 rounded-lg p-3 space-y-2">
                        @foreach($members as $member)
                            <label class="flex items-center gap-3 cursor-pointer hover:bg-gray-50 p-2 rounded-lg">
                                <input type="checkbox" name="user_ids[]" value="{{ $member->user->id }}"
                                    {{ in_array($member->user->id, old('user_ids', [])) ? 'checked' : '' }}
                                    class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                                <span class="text-sm text-gray-700">{{ $member->user->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <div class="flex gap-3 border-t pt-5">
                    <button type="submit"
                        class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-xl shadow-sm hover:shadow-md transition-all duration-200">
                        Tambah Tugas
                    </button>
                    <button type="button" onclick="closeCreateTaskModal()"
                        class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2.5 rounded-xl transition-colors duration-200">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL: Edit Tugas --}}
    <div id="modal-edit-task" class="hidden fixed inset-0 bg-black/40 z-50 flex items-start justify-center pt-20">
        <div class="bg-white rounded-xl shadow-md max-w-lg w-full mx-4">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <h3 class="font-bold text-gray-800">Edit Tugas</h3>
                <button type="button" onclick="closeEditTaskModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <form method="POST" id="edit-task-form" class="p-6">
                @csrf
                @method('PUT')
                <input type="hidden" name="task_id" id="edit-task-id">
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Judul Tugas</label>
                    <input type="text" name="judul" id="edit-task-judul" value=""
                        class="block w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi <span class="text-gray-400 font-normal">(opsional)</span></label>
                    <textarea name="deskripsi" id="edit-task-deskripsi" rows="2"
                        class="block w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Deadline</label>
                    <input type="date" name="deadline" id="edit-task-deadline" value=""
                        class="block w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Status</label>
                    <select name="status" id="edit-task-status"
                        class="block w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="belum">Belum</option>
                        <option value="proses">Proses</option>
                        <option value="menunggu">Menunggu ACC</option>
                        <option value="selesai">Selesai</option>
                    </select>
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tugaskan ke</label>
                    <div id="edit-task-members" class="border border-gray-300 rounded-lg p-3 space-y-2">
                        {{-- Checkboxes will be populated by JavaScript --}}
                    </div>
                </div>
                <div class="flex gap-3 border-t pt-5">
                    <button type="submit"
                        class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-xl shadow-sm hover:shadow-md transition-all duration-200">
                        Simpan Perubahan
                    </button>
                    <button type="button" onclick="closeEditTaskModal()"
                        class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2.5 rounded-xl transition-colors duration-200">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL: Upload File --}}
    <div id="modal-upload" class="hidden fixed inset-0 bg-black/40 z-50 flex items-start justify-center pt-20">
        <div class="bg-white rounded-xl shadow-md max-w-lg w-full mx-4">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <h3 class="font-bold text-gray-800">Upload Tugas</h3>
                <button type="button" onclick="closeUploadModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="p-6">
                <p class="text-sm text-gray-500 mb-4">Tugas: <span id="upload-task-name" class="font-semibold text-gray-700"></span></p>
                <p class="text-xs text-gray-400 mb-4">Status: <span id="upload-task-status" class="font-medium"></span></p>
                <form method="POST" id="upload-form" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Catatan <span class="text-gray-400 font-normal">(opsional)</span></label>
                        <textarea name="catatan" rows="2"
                            class="block w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                            placeholder="Tambahkan catatan..."></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Upload File Tugas</label>
                        <input type="file" name="file"
                            class="block w-full text-sm text-gray-500 border border-gray-300 rounded-lg px-3 py-2
                            file:mr-3 file:py-1.5 file:px-4 file:rounded-lg file:border-0
                            file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700
                            hover:file:bg-indigo-100">
                        <p class="text-xs text-gray-400 mt-1">Format: PDF, DOCX, PPTX, XLSX, ZIP, JPG, PNG. Maks 10MB.</p>
                    </div>
                    <div class="flex gap-3 border-t pt-5">
                        <button type="submit"
                            class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-xl shadow-sm hover:shadow-md transition-all duration-200">
                            Upload Tugas
                        </button>
                        <button type="button" onclick="closeUploadModal()"
                            class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2.5 rounded-xl transition-colors duration-200">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // ================================================
        // COPY GROUP CODE
        // ================================================
        function copyCode(code) {
            navigator.clipboard.writeText(code).then(() => {
                const icon = document.getElementById('copy-btn-icon');
                // Swap to checkmark
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>';
                setTimeout(() => {
                    icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184"/>';
                }, 2000);
            });
        }

        // ================================================
        // MODAL FUNCTIONS
        // ================================================

        // Tambah Tugas Modal
        function openCreateTaskModal() {
            document.getElementById('modal-create-task').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeCreateTaskModal() {
            document.getElementById('modal-create-task').classList.add('hidden');
            document.body.style.overflow = '';
        }

        // Edit Tugas Modal
        const editTaskMembers = @json($members->map(fn($m) => ['id' => $m->user->id, 'name' => $m->user->name]));

        function openEditTaskModal(taskId, judul, deskripsi, deadline, status) {
            document.getElementById('edit-task-id').value = taskId;
            document.getElementById('edit-task-judul').value = judul;
            document.getElementById('edit-task-deskripsi').value = deskripsi;
            document.getElementById('edit-task-deadline').value = deadline;
            document.getElementById('edit-task-status').value = status;
            document.getElementById('edit-task-form').action = '/tasks/' + taskId;

            // Get assigned user IDs from the task
            const taskElement = document.querySelector(`[data-task-id="${taskId}"]`);
            let assignedUserIds = [];
            if (taskElement) {
                assignedUserIds = JSON.parse(taskElement.dataset.anggotaIds || '[]');
            }

            // Populate member checkboxes
            const membersContainer = document.getElementById('edit-task-members');
            membersContainer.innerHTML = editTaskMembers.map(m => `
                <label class="flex items-center gap-3 cursor-pointer hover:bg-gray-50 p-2 rounded-lg">
                    <input type="checkbox" name="user_ids[]" value="${m.id}"
                        ${assignedUserIds.includes(m.id) ? 'checked' : ''}
                        class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                    <span class="text-sm text-gray-700">${m.name}</span>
                </label>
            `).join('');

            document.getElementById('modal-edit-task').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeEditTaskModal() {
            document.getElementById('modal-edit-task').classList.add('hidden');
            document.body.style.overflow = '';
        }

        // Upload Modal
        function openUploadModal(taskId, userId, taskName, status) {
            document.getElementById('upload-task-name').textContent = taskName;
            document.getElementById('upload-task-status').textContent = status === 'selesai' ? 'Selesai' :
                status === 'menunggu' ? 'Menunggu ACC' : status === 'proses' ? 'Proses' : 'Belum';
            document.getElementById('upload-form').action = '/tasks/' + taskId + '/upload/' + userId;

            document.getElementById('modal-upload').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeUploadModal() {
            document.getElementById('modal-upload').classList.add('hidden');
            document.body.style.overflow = '';
        }

        // Close modals on backdrop click
        document.getElementById('modal-create-task')?.addEventListener('click', function(e) {
            if (e.target === this) closeCreateTaskModal();
        });
        document.getElementById('modal-edit-task')?.addEventListener('click', function(e) {
            if (e.target === this) closeEditTaskModal();
        });
        document.getElementById('modal-upload')?.addEventListener('click', function(e) {
            if (e.target === this) closeUploadModal();
        });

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
        // FLOATING CHAT
        // ================================================
        function scrollChatToBottom() {
            const msgs = document.getElementById('chat-messages');
            if (msgs) msgs.scrollTop = msgs.scrollHeight;
        }

        // Chat functions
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
                    color: ${isMe ? 'white' : '#374151'};
                    padding: 8px 12px;
                    border-radius: ${isMe ? '12px 12px 2px 12px' : '12px 12px 12px 2px'};
                    font-size: 13px;
                    max-width: 75%;
                    word-break: break-word;
                ">${msg.pesan}</div>
            `;
            return div;
        }

        async function fetchMessages() {
            try {
                const res  = await fetch(fetchUrl);
                const data = await res.json();
                const box  = document.getElementById('chat-messages');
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
                    if (loading) loading.textContent = 'Belum ada pesan.';
                }
            } catch (e) {
                console.error('Gagal fetch pesan:', e);
            }
        }

        // AJAX form submit for chat
        const chatForm = document.getElementById('chat-form');
        if (chatForm) {
            chatForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const input = document.getElementById('chat-input');
                const message = input.value.trim();
                if (!message) return;

                const formData = new FormData();
                formData.append('pesan', message);
                formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

                fetch(chatForm.action, {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        input.value = '';
                        // Trigger fetch to get updated lastId and sync state
                        fetchMessages();
                    }
                })
                .catch(e => {
                    console.error('Gagal kirim pesan:', e);
                });
            });
        }

        // Poll for new messages
        fetchMessages();
        setInterval(fetchMessages, 5000);
    </script>

    {{-- ================================================ --}}
    {{-- CONFIRMATION MODALS --}}
    {{-- ================================================ --}}

    {{-- Archive Group Modal --}}
    <div x-show="confirmOpen && confirmType === 'archive'" x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4"
        @keydown.escape.window="closeModal()">
        <div class="bg-white rounded-xl shadow-lg max-w-md w-full"
            @click.stop>
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="font-bold text-gray-800 text-lg">Arsipkan Kelompok?</h3>
            </div>
            <div class="p-6">
                <p class="text-sm text-gray-600 mb-4">Apakah Anda yakin ingin mengarsipkan kelompok ini? Kelompok akan disembunyikan dari daftar aktif.</p>

                @if($incompleteTasks->count() > 0)
                    <div class="bg-amber-50 border border-amber-200 rounded-lg p-3 mb-4">
                        <p class="text-xs font-semibold text-amber-700 mb-2">⚠️ Ada tugas yang belum selesai:</p>
                        <ul class="text-xs text-amber-700 space-y-1">
                            @foreach($incompleteTasks->take(5) as $task)
                                <li>• {{ $task->judul }}
                                    @if($task->members->count() > 0)
                                        <span class="text-amber-600">({{ $task->members->first()->user->name }})</span>
                                    @endif
                                </li>
                            @endforeach
                            @if($incompleteTasks->count() > 5)
                                <li class="italic">... dan {{ $incompleteTasks->count() - 5 }} tugas lainnya</li>
                            @endif
                        </ul>
                    </div>
                @else
                    <div class="bg-emerald-50 border border-emerald-200 rounded-lg p-3 mb-4">
                        <p class="text-xs text-emerald-700">✓ Semua tugas sudah selesai</p>
                    </div>
                @endif
            </div>
            <div class="px-6 py-4 border-t border-gray-100 flex gap-3">
                <button type="button" @click="closeModal()"
                    class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2.5 rounded-xl transition-colors duration-200 text-sm">
                    Batal
                </button>
                <form method="POST" action="{{ route('groups.archive', $group) }}" class="flex-1">
                    @csrf
                    <button type="submit"
                        class="w-full bg-amber-500 hover:bg-amber-600 text-white font-semibold py-2.5 rounded-xl shadow-sm hover:shadow-md transition-all duration-200 text-sm">
                        Arsipkan
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Delete Group Modal --}}
    <div x-show="confirmOpen && confirmType === 'deleteGroup'" x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4"
        @keydown.escape.window="closeModal()">
        <div class="bg-white rounded-xl shadow-lg max-w-md w-full"
            @click.stop>
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="font-bold text-red-600 text-lg">Hapus Kelompok Secara Permanen?</h3>
            </div>
            <div class="p-6">
                <p class="text-sm text-red-600 font-semibold mb-2">⚠️ Tindakan ini tidak dapat dibatalkan!</p>
                <p class="text-sm text-gray-600 mb-4">Semua data kelompok, tugas, dan pesan akan dihapus permanen dari sistem.</p>

                @if($incompleteTasks->count() > 0)
                    <div class="bg-red-50 border border-red-200 rounded-lg p-3 mb-4">
                        <p class="text-xs font-semibold text-red-700 mb-2">Ada tugas yang belum selesai:</p>
                        <ul class="text-xs text-red-700 space-y-1">
                            @foreach($incompleteTasks->take(5) as $task)
                                <li>• {{ $task->judul }}
                                    @if($task->members->count() > 0)
                                        <span class="text-red-600">({{ $task->members->first()->user->name }})</span>
                                    @endif
                                </li>
                            @endforeach
                            @if($incompleteTasks->count() > 5)
                                <li class="italic">... dan {{ $incompleteTasks->count() - 5 }} tugas lainnya</li>
                            @endif
                        </ul>
                    </div>
                @else
                    <div class="bg-emerald-50 border border-emerald-200 rounded-lg p-3 mb-4">
                        <p class="text-xs text-emerald-700">✓ Semua tugas sudah selesai</p>
                    </div>
                @endif
            </div>
            <div class="px-6 py-4 border-t border-gray-100 flex gap-3">
                <button type="button" @click="closeModal()"
                    class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2.5 rounded-xl transition-colors duration-200 text-sm">
                    Batal
                </button>
                <form method="POST" action="{{ route('groups.destroy', $group) }}" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="w-full bg-red-500 hover:bg-red-600 text-white font-semibold py-2.5 rounded-xl shadow-sm hover:shadow-md transition-all duration-200 text-sm">
                        Hapus Permanen
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Delete Task Modal --}}
    <div x-show="confirmOpen && confirmType === 'deleteTask'" x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4"
        @keydown.escape.window="closeModal()">
        <div class="bg-white rounded-xl shadow-lg max-w-md w-full"
            @click.stop>
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="font-bold text-red-600 text-lg">Hapus Tugas?</h3>
            </div>
            <div class="p-6">
                <p class="text-sm text-gray-600 mb-2">Yakin ingin menghapus tugas ini?</p>
                <p class="text-sm text-red-600 font-medium">Tindakan ini tidak dapat dibatalkan.</p>
            </div>
            <div class="px-6 py-4 border-t border-gray-100 flex gap-3">
                <button type="button" @click="closeModal()"
                    class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2.5 rounded-xl transition-colors duration-200 text-sm">
                    Batal
                </button>
                <form method="POST" :action="'/tasks/' + selectedTaskId" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="w-full bg-red-500 hover:bg-red-600 text-white font-semibold py-2.5 rounded-xl shadow-sm hover:shadow-md transition-all duration-200 text-sm">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>

    </div>

</x-app-layout>
