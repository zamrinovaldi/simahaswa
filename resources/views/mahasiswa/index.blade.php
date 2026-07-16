<x-app-layout>
    <x-slot name="header">
        Data Mahasiswa
    </x-slot>

    <div class="mb-4 flex justify-between items-center">
        <h2 class="text-xl text-gray-700">Data Mahasiswa</h2>
        <a href="{{ route('mahasiswa.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm flex items-center gap-2 transition-colors shadow-sm">
            <i class="fa-solid fa-plus"></i> Tambah Mahasiswa
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Filter Card -->
    <div class="bg-white rounded shadow-sm border border-gray-100 mb-6">
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
            <h3 class="text-gray-600 font-semibold flex items-center gap-2">
                <i class="fa-solid fa-filter"></i> Filter Data
            </h3>
        </div>
        <div class="p-4">
            <form action="{{ route('mahasiswa.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-xs font-semibold text-gray-500 mb-1">Cari Nama / NIM</label>
                    <input type="text" name="search" value="{{ request('search') }}" class="w-full text-sm border-gray-300 rounded focus:ring-blue-500 focus:border-blue-500" placeholder="Ketik nama atau NIM...">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1">Status</label>
                    <select name="status" class="w-full text-sm border-gray-300 rounded focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua Status</option>
                        <option value="Aktif" {{ request('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Nonaktif" {{ request('status') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1">Program Studi</label>
                    <select name="program_studi_id" class="w-full text-sm border-gray-300 rounded focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua Prodi</option>
                        @foreach($prodis as $prodi)
                            <option value="{{ $prodi->id }}" {{ request('program_studi_id') == $prodi->id ? 'selected' : '' }}>{{ $prodi->nama_prodi }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <div class="flex-1">
                        <label class="block text-xs font-semibold text-gray-500 mb-1">Angkatan</label>
                        <input type="text" name="angkatan" value="{{ request('angkatan') }}" class="w-full text-sm border-gray-300 rounded focus:ring-blue-500 focus:border-blue-500" placeholder="e.g. 2024">
                    </div>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white p-2 rounded transition-colors w-10 flex justify-center items-center h-10">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded shadow-sm border border-gray-100">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h3 class="text-blue-600 font-semibold flex items-center gap-2">
                <i class="fa-solid fa-users"></i> Daftar Mahasiswa
            </h3>
            <span class="text-gray-400 text-xs">{{ $mahasiswas->total() }} data ditemukan</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-100/50 text-gray-500 text-sm">
                        <th class="px-6 py-3 font-semibold border-b border-gray-100 w-16">#</th>
                        <th class="px-6 py-3 font-semibold border-b border-gray-100">NIM</th>
                        <th class="px-6 py-3 font-semibold border-b border-gray-100">Nama</th>
                        <th class="px-6 py-3 font-semibold border-b border-gray-100">Program Studi</th>
                        <th class="px-6 py-3 font-semibold border-b border-gray-100">Angkatan</th>
                        <th class="px-6 py-3 font-semibold border-b border-gray-100">Status</th>
                        <th class="px-6 py-3 font-semibold border-b border-gray-100 w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-600 divide-y divide-gray-100">
                    @forelse ($mahasiswas as $index => $mahasiswa)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4">{{ $mahasiswas->firstItem() + $index }}</td>
                            <td class="px-6 py-4 text-pink-500 font-medium">{{ $mahasiswa->nim }}</td>
                            <td class="px-6 py-4 flex items-center gap-3">
                                @if($mahasiswa->avatar)
                                    <img src="{{ asset('storage/' . $mahasiswa->avatar) }}" alt="Avatar" class="w-8 h-8 rounded-full object-cover border border-gray-200">
                                @else
                                    <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-gray-500">
                                        <i class="fa-solid fa-user text-xs"></i>
                                    </div>
                                @endif
                                <div>
                                    <div class="font-medium text-gray-800">{{ $mahasiswa->nama }}</div>
                                    <div class="text-xs text-gray-400">{{ $mahasiswa->email }}</div>
                                </div>
                            </td>
                            <td class="px-6 py-4">{{ $mahasiswa->programStudi->nama_prodi ?? '-' }}</td>
                            <td class="px-6 py-4 text-gray-500">{{ $mahasiswa->angkatan }}</td>
                            <td class="px-6 py-4">
                                @if($mahasiswa->status == 'Aktif')
                                    <span class="bg-green-500 text-white text-[10px] font-bold px-2 py-1 rounded">{{ $mahasiswa->status }}</span>
                                @else
                                    <span class="bg-red-500 text-white text-[10px] font-bold px-2 py-1 rounded">{{ $mahasiswa->status }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 flex gap-1">
                                <a href="#" class="bg-teal-500 hover:bg-teal-600 text-white p-1.5 rounded transition-colors" title="Lihat">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="{{ route('mahasiswa.edit', $mahasiswa->id) }}" class="bg-yellow-400 hover:bg-yellow-500 text-white p-1.5 rounded transition-colors" title="Edit">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('mahasiswa.destroy', $mahasiswa->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?');" class="inline">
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
                                Belum ada data mahasiswa yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-3 border-t border-gray-100 text-xs text-gray-400 bg-gray-50/30">
            {{ $mahasiswas->links() }}
        </div>
    </div>
</x-app-layout>
