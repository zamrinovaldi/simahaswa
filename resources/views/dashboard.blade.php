<x-app-layout>
    <x-slot name="header">
        Dashboard
    </x-slot>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Prodi Card -->
        <div class="bg-white rounded shadow-sm border-l-4 border-teal-400 p-5 flex items-center justify-between">
            <div>
                <div class="text-xs font-bold text-teal-400 uppercase mb-1">TOTAL PROGRAM STUDI</div>
                <div class="text-2xl font-semibold text-gray-700">{{ $totalProdi }}</div>
            </div>
            <div class="text-gray-200">
                <i class="fa-solid fa-building-columns text-4xl"></i>
            </div>
        </div>

        <!-- Mahasiswa Card -->
        <div class="bg-white rounded shadow-sm border-l-4 border-blue-500 p-5 flex items-center justify-between">
            <div>
                <div class="text-xs font-bold text-blue-500 uppercase mb-1">TOTAL MAHASISWA</div>
                <div class="text-2xl font-semibold text-gray-700">{{ $totalMahasiswa }}</div>
            </div>
            <div class="text-gray-200">
                <i class="fa-solid fa-users text-4xl"></i>
            </div>
        </div>

        <!-- Nilai Card -->
        <div class="bg-white rounded shadow-sm border-l-4 border-green-400 p-5 flex items-center justify-between">
            <div>
                <div class="text-xs font-bold text-green-400 uppercase mb-1">TOTAL DATA NILAI</div>
                <div class="text-2xl font-semibold text-gray-700">{{ $totalNilai }}</div>
            </div>
            <div class="text-gray-200">
                <i class="fa-solid fa-chart-simple text-4xl"></i>
            </div>
        </div>
    </div>

    <!-- Table Mahasiswa Terbaru -->
    <div class="bg-white rounded shadow-sm border border-gray-100">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h3 class="text-blue-600 font-semibold flex items-center gap-2">
                <i class="fa-solid fa-users"></i> Mahasiswa Terbaru
            </h3>
            <a href="#" class="bg-blue-500 hover:bg-blue-600 text-white text-xs px-3 py-1.5 rounded transition-colors">
                Lihat Semua
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-100/50 text-gray-500 text-sm">
                        <th class="px-6 py-3 font-semibold border-b border-gray-100">NIM</th>
                        <th class="px-6 py-3 font-semibold border-b border-gray-100">Nama</th>
                        <th class="px-6 py-3 font-semibold border-b border-gray-100">Program Studi</th>
                        <th class="px-6 py-3 font-semibold border-b border-gray-100">Angkatan</th>
                        <th class="px-6 py-3 font-semibold border-b border-gray-100">Status</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-600 divide-y divide-gray-100">
                    @forelse ($mahasiswas as $mahasiswa)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4">{{ $mahasiswa->nim }}</td>
                            <td class="px-6 py-4">{{ $mahasiswa->nama }}</td>
                            <td class="px-6 py-4">{{ $mahasiswa->programStudi->nama_prodi ?? '-' }}</td>
                            <td class="px-6 py-4">{{ $mahasiswa->angkatan }}</td>
                            <td class="px-6 py-4">
                                @if($mahasiswa->status == 'Aktif')
                                    <span class="bg-green-500 text-white text-[10px] font-bold px-2 py-1 rounded">{{ $mahasiswa->status }}</span>
                                @else
                                    <span class="bg-red-500 text-white text-[10px] font-bold px-2 py-1 rounded">{{ $mahasiswa->status }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-400">
                                Belum ada data mahasiswa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
