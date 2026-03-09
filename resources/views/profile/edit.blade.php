<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Profile
        </h2>
    </x-slot>

    <div class="py-8 max-w-4xl mx-auto sm:px-6 lg:px-8">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            {{-- Kiri: Info Akun --}}
            <div class="bg-white rounded-xl shadow p-5 border border-gray-100">
                <h3 class="text-base font-bold text-gray-800 mb-1">Informasi Akun</h3>
                <p class="text-xs text-gray-400 mb-4">Perbarui nama dan email akunmu.</p>

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('patch')

                    <div class="mb-3">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Nama</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}"
                            class="block w-full border-gray-300 rounded-lg shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}"
                            class="block w-full border-gray-300 rounded-lg shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500">
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-5 py-2 rounded-lg shadow transition duration-200">
                            Simpan
                        </button>
                        @if(session('status') === 'profile-updated')
                            <p class="text-xs text-green-600">Tersimpan!</p>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Kanan: Ubah Password --}}
            <div class="bg-white rounded-xl shadow p-5 border border-gray-100">
                <h3 class="text-base font-bold text-gray-800 mb-1">Ubah Password</h3>
                <p class="text-xs text-gray-400 mb-4">Pastikan password baru minimal 8 karakter.</p>

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('put')

                    <div class="mb-3">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Password Saat Ini</label>
                        <input type="password" name="current_password"
                            class="block w-full border-gray-300 rounded-lg shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500">
                        @error('current_password', 'updatePassword')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Password Baru</label>
                        <input type="password" name="password"
                            class="block w-full border-gray-300 rounded-lg shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500">
                        @error('password', 'updatePassword')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation"
                            class="block w-full border-gray-300 rounded-lg shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-5 py-2 rounded-lg shadow transition duration-200">
                            Simpan Password
                        </button>
                        @if(session('status') === 'password-updated')
                            <p class="text-xs text-green-600">Berhasil diubah!</p>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Bawah: Hapus Akun (full width) --}}
            <div class="md:col-span-2 bg-white rounded-xl shadow p-5 border border-red-100">
                <h3 class="text-base font-bold text-red-600 mb-1">Hapus Akun</h3>
                <p class="text-xs text-gray-400 mb-4">Setelah dihapus, semua data akan hilang permanen.</p>

                <form method="POST" action="{{ route('profile.destroy') }}"
                    onsubmit="return confirm('Yakin ingin hapus akun?')"
                    class="flex items-end gap-4">
                    @csrf
                    @method('delete')

                    <div class="flex-1">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Konfirmasi Password</label>
                        <input type="password" name="password" placeholder="Masukkan password"
                            class="block w-full border-gray-300 rounded-lg shadow-sm text-sm focus:ring-red-500 focus:border-red-500">
                        @error('password', 'userDeletion')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                        class="bg-red-500 hover:bg-red-600 text-white text-sm font-semibold px-5 py-2 rounded-lg shadow transition duration-200 whitespace-nowrap">
                        Hapus Akun
                    </button>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>