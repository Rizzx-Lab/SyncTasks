<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Gabung Kelompok
        </h2>
    </x-slot>

    <div class="py-8 max-w-md mx-auto sm:px-6 lg:px-8">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">

            <h3 class="text-lg font-bold text-gray-800 mb-1">Gabung Kelompok</h3>
            <p class="text-sm text-gray-500 mb-6">Masukkan kode unik dari ketuamu untuk bergabung.</p>

            <form method="POST" action="{{ route('groups.join') }}">
                @csrf

                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Kode Kelompok</label>
                    <input type="text" name="kode_unik" value="{{ old('kode_unik') }}"
                        class="block w-full border border-gray-300 rounded-lg px-3 py-2 text-sm text-center font-mono font-bold uppercase focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                        placeholder="XXXXXX" maxlength="6">
                    @error('kode_unik')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-3 border-t pt-5">
                    <button type="submit"
                        class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-xl shadow-sm hover:shadow-md transition-all duration-200">
                        Gabung
                    </button>
                    <a href="{{ route('dashboard') }}"
                        class="flex-1 text-center bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2.5 rounded-xl transition-colors duration-200">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
