<x-app-layout>
    <x-slot name="header">
        Data Program Studi
    </x-slot>

    <div class="mb-4 flex justify-between items-center">
        <h2 class="text-xl text-gray-700">Data Program Studi</h2>
        <a href="{{ route('prodi.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-sm flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> Tambah Prodi
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded shadow-sm border border-gray-100">
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
            <h3 class="text-blue-600 font-semibold flex items-center gap-2">
                <i class="fa-solid fa-building-columns"></i> Daftar Program Studi
            </h3>
            <span class="bg-blue-100 text-blue-700 text-xs font-bold px-2 py-1 rounded-full">{{ $prodis->count() }} Total</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-100/50 text-gray-500 text-sm">
                        <th class="px-6 py-3 font-semibold border-b border-gray-100 w-16">#</th>
                        <th class="px-6 py-3 font-semibold border-b border-gray-100">Kode Prodi</th>
                        <th class="px-6 py-3 font-semibold border-b border-gray-100">Nama Program Studi</th>
                        <th class="px-6 py-3 font-semibold border-b border-gray-100">Jenjang</th>
                        <th class="px-6 py-3 font-semibold border-b border-gray-100">Status</th>
                        <th class="px-6 py-3 font-semibold border-b border-gray-100 w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-600 divide-y divide-gray-100">
                    @forelse ($prodis as $index => $prodi)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4">{{ $index + 1 }}</td>
                            <td class="px-6 py-4">{{ $prodi->kode_prodi }}</td>
                            <td class="px-6 py-4">{{ $prodi->nama_prodi }}</td>
                            <td class="px-6 py-4">
                                <span class="bg-teal-100 text-teal-700 text-xs font-bold px-2 py-1 rounded">{{ $prodi->jenjang }}</span>
                            </td>
                            <td class="px-6 py-4">
                                @if($prodi->status == 'Aktif')
                                    <span class="bg-green-500 text-white text-[10px] font-bold px-2 py-1 rounded">{{ $prodi->status }}</span>
                                @else
                                    <span class="bg-red-500 text-white text-[10px] font-bold px-2 py-1 rounded">{{ $prodi->status }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 flex gap-1">
                                <a href="{{ route('prodi.edit', $prodi->id) }}" class="bg-yellow-400 hover:bg-yellow-500 text-white p-1.5 rounded transition-colors" title="Edit">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('prodi.destroy', $prodi->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?');" class="inline">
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
                            <td colspan="6" class="px-6 py-8 text-center text-gray-400">
                                Belum ada data program studi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-3 border-t border-gray-100 text-xs text-gray-400">
            Menampilkan 1-{{ $prodis->count() }} dari {{ $prodis->count() }} data
        </div>
    </div>
</x-app-layout>
