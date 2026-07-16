<x-app-layout>
    <x-slot name="header">
        Data Nilai Mahasiswa
    </x-slot>

    <div class="mb-4 flex justify-between items-center">
        <h2 class="text-xl text-gray-700">Data Nilai</h2>
        <a href="{{ route('nilai.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm flex items-center gap-2 transition-colors shadow-sm">
            <i class="fa-solid fa-plus"></i> Input Nilai
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded shadow-sm border border-gray-100">
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
            <h3 class="text-blue-600 font-semibold flex items-center gap-2">
                <i class="fa-solid fa-chart-simple"></i> Daftar Nilai
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-100/50 text-gray-500 text-sm">
                        <th class="px-6 py-3 font-semibold border-b border-gray-100 w-16">#</th>
                        <th class="px-6 py-3 font-semibold border-b border-gray-100">Mahasiswa</th>
                        <th class="px-6 py-3 font-semibold border-b border-gray-100">Mata Kuliah</th>
                        <th class="px-6 py-3 font-semibold border-b border-gray-100">SKS</th>
                        <th class="px-6 py-3 font-semibold border-b border-gray-100">Nilai Angka</th>
                        <th class="px-6 py-3 font-semibold border-b border-gray-100">Nilai Huruf</th>
                        <th class="px-6 py-3 font-semibold border-b border-gray-100 w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-600 divide-y divide-gray-100">
                    @forelse ($nilais as $index => $nilai)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4">{{ $index + 1 }}</td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-800">{{ $nilai->mahasiswa->nama ?? 'Data Terhapus' }}</div>
                                <div class="text-xs text-pink-500">{{ $nilai->mahasiswa->nim ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4 text-blue-600 font-medium">{{ $nilai->matakuliah->nama_mk ?? 'Data Terhapus' }}</td>
                            <td class="px-6 py-4">{{ $nilai->matakuliah->sks ?? '-' }}</td>
                            <td class="px-6 py-4 font-semibold">{{ $nilai->nilai_angka }}</td>
                            <td class="px-6 py-4">
                                @php
                                    $color = match($nilai->nilai_huruf) {
                                        'A' => 'bg-green-500',
                                        'B' => 'bg-blue-500',
                                        'C' => 'bg-yellow-500',
                                        'D' => 'bg-orange-500',
                                        default => 'bg-red-500'
                                    };
                                @endphp
                                <span class="{{ $color }} text-white text-[11px] font-bold px-2 py-1 rounded">{{ $nilai->nilai_huruf }}</span>
                            </td>
                            <td class="px-6 py-4 flex gap-1">
                                <a href="{{ route('nilai.edit', $nilai->id) }}" class="bg-yellow-400 hover:bg-yellow-500 text-white p-1.5 rounded transition-colors" title="Edit">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('nilai.destroy', $nilai->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white p-1.5 rounded transition-colors" title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-400">
                                Belum ada data nilai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
