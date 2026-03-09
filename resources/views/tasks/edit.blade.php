<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Tugas — {{ $task->judul }}
        </h2>
    </x-slot>

    <div class="py-8 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white rounded-xl shadow p-6 border border-gray-100">

            @if($myRole === 'ketua')
                <h3 class="text-lg font-bold text-gray-800 mb-1">Edit Tugas</h3>
                <p class="text-sm text-gray-400 mb-6">Ubah detail tugas atau reassign ke anggota lain.</p>
            @else
                <h3 class="text-lg font-bold text-gray-800 mb-1">Update Tugas</h3>
                <p class="text-sm text-gray-400 mb-6">Perbarui status dan upload file hasil tugasmu.</p>

                {{-- Info Tugas untuk Anggota --}}
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <p class="text-xs text-gray-400 uppercase tracking-wide mb-1">Tugas</p>
                    <p class="font-bold text-gray-800">{{ $task->judul }}</p>
                    @if($task->deskripsi)
                        <p class="text-sm text-gray-500 mt-1">{{ $task->deskripsi }}</p>
                    @endif
                    <p class="text-sm text-gray-500 mt-2">
                        Deadline: {{ \Carbon\Carbon::parse($task->deadline)->format('d M Y') }}
                    </p>
                </div>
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
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Tugaskan ke</label>
                        <select name="user_id"
                            class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            @foreach($members as $member)
                                <option value="{{ $member->user->id }}"
                                    {{ old('user_id', $task->user_id) == $member->user->id ? 'selected' : '' }}>
                                    {{ $member->user->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Deadline</label>
                        <input type="date" name="deadline"
                            value="{{ old('deadline', $task->deadline) }}"
                            class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        @error('deadline')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                @endif

                {{-- Status --}}
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Status</label>
                    <select name="status"
                        class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="belum" {{ old('status', $task->status) === 'belum' ? 'selected' : '' }}>
                            Belum Dikerjakan
                        </option>
                        <option value="proses" {{ old('status', $task->status) === 'proses' ? 'selected' : '' }}>
                            Sedang Dikerjakan
                        </option>
                        <option value="selesai" {{ old('status', $task->status) === 'selesai' ? 'selected' : '' }}>
                            Selesai
                        </option>
                    </select>
                    @error('status')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Upload File (hanya anggota) --}}
                @if($myRole !== 'ketua')
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Upload File Tugas</label>

                        {{-- File sudah ada --}}
                        @if($task->file_path)
                            <div class="bg-green-50 border border-green-200 rounded-lg p-3 mb-3 flex justify-between items-center">
                                <div>
                                    <p class="text-xs text-green-600 font-semibold">File sudah diupload</p>
                                    <p class="text-xs text-gray-500 mt-0.5">{{ $task->file_name }}</p>
                                    <p class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($task->uploaded_at)->format('d M Y, H:i') }}</p>
                                </div>
                                <a href="{{ route('tasks.download', $task) }}"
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
                        Simpan Perubahan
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