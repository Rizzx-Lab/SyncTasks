<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Gabung Kelompok
        </h2>
    </x-slot>

    <div class="py-8 max-w-md mx-auto sm:px-6 lg:px-8">
        <div class="bg-white rounded-xl shadow p-6 border border-gray-100">

            <h3 class="text-lg font-bold text-gray-800 mb-1">Gabung Kelompok</h3>
            <p class="text-sm text-gray-400 mb-6">Masukkan kode unik dari ketuamu untuk bergabung.</p>

            <form method="POST" action="{{ route('groups.join') }}">
                @csrf

                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Kode Kelompok</label>
                    <input type="text" name="kode_unik" value="{{ old('kode_unik') }}"
                        class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm text-center font-mono font-bold text-2xl tracking-widest uppercase focus:ring-indigo-500 focus:border-indigo-500"
                        placeholder="XXXXXX" maxlength="6">
                    @error('kode_unik')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-3 border-t pt-5">
                    <button type="submit"
                        class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-lg shadow transition duration-200">
                        Gabung
                    </button>
                    <a href="{{ route('dashboard') }}"
                        class="flex-1 text-center bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2.5 rounded-lg transition duration-200">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>