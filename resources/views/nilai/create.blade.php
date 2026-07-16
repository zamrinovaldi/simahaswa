<x-app-layout>
    <x-slot name="header">
        Input Data Nilai
    </x-slot>

    <div class="mb-4">
        <a href="{{ route('nilai.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center gap-2 text-sm">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="bg-white rounded shadow-sm border border-gray-100 max-w-2xl">
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
            <h3 class="text-gray-700 font-semibold flex items-center gap-2">
                <i class="fa-solid fa-square-plus"></i> Form Input Nilai
            </h3>
        </div>
        <div class="p-6">
            <form action="{{ route('nilai.store') }}" method="POST">
                @csrf
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="mahasiswa_id">
                        Mahasiswa
                    </label>
                    <select class="shadow-sm border border-gray-300 rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500" id="mahasiswa_id" name="mahasiswa_id" required>
                        <option value="">Pilih Mahasiswa</option>
                        @foreach($mahasiswas as $mhs)
                            <option value="{{ $mhs->id }}" {{ old('mahasiswa_id') == $mhs->id ? 'selected' : '' }}>
                                {{ $mhs->nim }} - {{ $mhs->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('mahasiswa_id')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="matakuliah_id">
                        Mata Kuliah
                    </label>
                    <select class="shadow-sm border border-gray-300 rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500" id="matakuliah_id" name="matakuliah_id" required>
                        <option value="">Pilih Mata Kuliah</option>
                        @foreach($matakuliahs as $mk)
                            <option value="{{ $mk->id }}" {{ old('matakuliah_id') == $mk->id ? 'selected' : '' }}>
                                {{ $mk->kode_mk }} - {{ $mk->nama_mk }} ({{ $mk->sks }} SKS)
                            </option>
                        @endforeach
                    </select>
                    @error('matakuliah_id')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="nilai_angka">
                        Nilai Angka (0-100)
                    </label>
                    <input class="shadow-sm appearance-none border border-gray-300 rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500" id="nilai_angka" type="number" name="nilai_angka" value="{{ old('nilai_angka') }}" required min="0" max="100" step="0.01">
                    <p class="text-xs text-gray-500 mt-1">Nilai huruf akan dihitung otomatis (A: &ge;85, B: &ge;70, C: &ge;55, D: &ge;40, E: &lt;40)</p>
                    @error('nilai_angka')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end border-t border-gray-100 pt-4">
                    <button class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded focus:outline-none focus:shadow-outline transition-colors" type="submit">
                        Simpan Nilai
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
