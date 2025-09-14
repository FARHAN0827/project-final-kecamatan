<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Kegiatan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between mb-4">
                        <a href="{{ route('admin.kegiatan.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-800 focus:outline-none focus:ring focus:ring-blue-300 disabled:opacity-25 transition">
                            Tambah Kegiatan
                        </a>
                        <form method="GET" action="{{ route('admin.kegiatan.index') }}" class="flex">
                            <select name="filter" class="border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm mr-2">
                                <option value="all">Semua Kegiatan</option>
                                <option value="upcoming" {{ request('filter') == 'upcoming' ? 'selected' : '' }}>Mendatang</option>
                                <option value="past" {{ request('filter') == 'past' ? 'selected' : '' }}>Selesai</option>
                            </select>
                            <input type="text" name="search" placeholder="Cari kegiatan..." class="border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm mr-2" value="{{ request('search') }}">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring focus:ring-gray-300 disabled:opacity-25 transition">
                                Filter
                            </button>
                        </form>
                    </div>

                    @if ($message = Session::get('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ $message }}</span>
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gambar</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Kegiatan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal/Waktu</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lokasi</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($kegiatan as $k)
                                    <tr>
                                        <td class="px-6 py-4">
                                            @if($k->gambar)
                                                <img src="{{ asset('storage/'.$k->gambar) }}" class="w-16 h-16 object-cover rounded" alt="Gambar Kegiatan">
                                            @else
                                                <div class="w-16 h-16 bg-gray-200 flex items-center justify-center rounded">
                                                    <span class="text-xs text-gray-500">No Image</span>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">{{ $k->nama_kegiatan }}</td>
                                        <td class="px-6 py-4">
                                            {{ $k->tanggal->format('d M Y') }}<br>
                                            {{ $k->waktu }}
                                        </td>
                                        <td class="px-6 py-4">{{ $k->lokasi }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <a href="{{ route('admin.kegiatan.show', $k->id) }}" class="text-blue-600 hover:text-blue-800 mr-3">Detail</a>
                                            <a href="{{ route('admin.kegiatan.edit', $k->id) }}" class="text-yellow-600 hover:text-yellow-800 mr-3">Edit</a>
                                            <form action="{{ route('admin.kegiatan.destroy', $k->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus kegiatan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $kegiatan->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>