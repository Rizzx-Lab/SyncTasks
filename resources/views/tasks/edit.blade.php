<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $myRole === 'ketua' ? 'Edit Tugas' : 'Upload Tugas' }} — {{ $task->judul }}
        </h2>
    </x-slot>

    <div class="py-8 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white rounded-xl shadow p-6 border border-gray-100">

            @if($myRole === 'ketua')
                <h3 class="text-lg font-bold text-gray-800 mb-1">Edit Tugas</h3>
                <p class="text-sm text-gray-400 mb-6">Ubah detail tugas atau reassign ke anggota lain.</p>
            @else
                <h3 class="text-lg font-bold text-gray-800 mb-1">Upload Tugas</h3>
                <p class="text-sm text-gray-400 mb-6">Upload file hasil tugasmu dan tambahkan catatan.</p>

                {{-- Info Tugas untuk Anggota --}}
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <p class="text-xs text-gray-400 uppercase tracking-wide mb-1">Detail Tugas</p>
                    <p class="font-bold text-gray-800">{{ $task->judul }}</p>
                    @if($task->deskripsi)
                        <p class="text-sm text-gray-500 mt-1">{{ $task->deskripsi }}</p>
                    @endif
                    <p class="text-sm text-gray-500 mt-2">
                        Deadline: {{ \Carbon\Carbon::parse($task->deadline)->format('d M Y') }}
                    </p>
                    <div class="mt-2">
                        @php $st = $myTaskMember?->status ?? 'belum'; @endphp
                        <span class="text-xs px-2 py-1 rounded-full font-semibold
                            {{ $st === 'selesai' ? 'bg-green-100 text-green-700' :
                               ($st === 'menunggu' ? 'bg-blue-100 text-blue-700' :
                               ($st === 'proses' ? 'bg-yellow-100 text-yellow-700' :
                               'bg-red-100 text-red-700')) }}">
                            {{ $st === 'selesai' ? 'Selesai' :
                               ($st === 'menunggu' ? 'Menunggu ACC' :
                               ($st === 'proses' ? 'Sedang Proses' : 'Belum Dikerjakan')) }}
                        </span>
                    </div>
                </div>

                {{-- Info kalau menunggu ACC --}}
                @if($myTaskMember?->status === 'menunggu')
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 mb-4">
                        <p class="text-xs text-blue-700 font-semibold">Tugasmu sedang menunggu ACC dari ketua.</p>
                        <p class="text-xs text-blue-500 mt-0.5">Kamu masih bisa upload ulang file jika perlu revisi.</p>
                    </div>
                @endif

                {{-- Info kalau sudah selesai --}}
                @if($myTaskMember?->status === 'selesai')
                    <div class="bg-green-50 border border-green-200 rounded-lg p-3 mb-4">
                        <p class="text-xs text-green-700 font-semibold">Tugasmu sudah di-ACC oleh ketua.</p>
                    </div>
                @endif
            @endif

            <form method="POST" action="{{ route('tasks.update', $task) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @if($myRole === 'ketua')
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Judul Tugas</label>
                        <input type="text" name="judul" value="{{ old('judul', $task->judul) }}"
                            class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        @error('judul')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi <span class="text-gray-400 font-normal">(opsional)</span></label>
                        <textarea name="deskripsi" rows="3"
                            class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('deskripsi', $task->deskripsi) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tugaskan ke</label>
                        <div class="border border-gray-300 rounded-lg p-3 space-y-2">
                            @foreach($members as $member)
                                <label class="flex items-center gap-3 cursor-pointer hover:bg-gray-50 p-2 rounded-lg">
                                    <input type="checkbox" name="user_ids[]" value="{{ $member->user->id }}"
                                        {{ in_array($member->user->id, old('user_ids', $task->users->pluck('id')->toArray())) ? 'checked' : '' }}
                                        class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                                    <span class="text-sm text-gray-700">{{ $member->user->name }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('user_ids')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Deadline</label>
                        <input type="date" name="deadline" value="{{ old('deadline', $task->deadline) }}"
                            class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        @error('deadline')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                @else
                    {{-- Catatan --}}
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Catatan <span class="text-gray-400 font-normal">(opsional)</span></label>
                        <textarea name="catatan" rows="3"
                            class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                            placeholder="Tambahkan catatan untuk tugasmu...">{{ old('catatan', $myTaskMember?->catatan) }}</textarea>
                    </div>

                    {{-- Upload File --}}
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Upload File Tugas</label>

                        @if($myTaskMember?->file_path)
                            <div class="bg-green-50 border border-green-200 rounded-lg p-3 mb-3 flex justify-between items-center">
                                <div>
                                    <p class="text-xs text-green-600 font-semibold">File sudah diupload</p>
                                    <p class="text-xs text-gray-500 mt-0.5">{{ $myTaskMember->file_name }}</p>
                                    <p class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($myTaskMember->uploaded_at)->format('d M Y, H:i') }}</p>
                                </div>
                                <a href="{{ route('tasks.download', [$task, auth()->id()]) }}"
                                    class="text-xs bg-green-600 text-white px-3 py-1.5 rounded-lg hover:bg-green-700 transition">
                                    Download
                                </a>
                            </div>
                            <p class="text-xs text-gray-400 mb-2">Upload file baru untuk mengganti file lama.</p>
                        @endif

                        <input type="file" name="file"
                            class="block w-full text-sm text-gray-500 border border-gray-300 rounded-lg p-2
                            file:mr-3 file:py-1.5 file:px-4 file:rounded-lg file:border-0
                            file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700
                            hover:file:bg-indigo-100">
                        <p class="text-xs text-gray-400 mt-1">Format: PDF, DOCX, PPTX, XLSX, ZIP, JPG, PNG. Maks 10MB.</p>
                        @error('file')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                @endif

                <div class="flex gap-3 border-t pt-5">
                    <button type="submit"
                        class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-lg shadow transition duration-200">
                        {{ $myRole === 'ketua' ? 'Simpan Perubahan' : 'Upload Tugas' }}
                    </button>
                    <a href="{{ route('groups.show', $group) }}"
                        class="flex-1 text-center bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2.5 rounded-lg transition duration-200">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>