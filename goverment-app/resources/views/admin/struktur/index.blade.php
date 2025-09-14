<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Struktur Organisasi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between mb-4">
                        <a href="{{ route('admin.struktur.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            + Tambah Anggota
                        </a>
                        <form method="GET" action="{{ route('admin.struktur.index') }}" class="flex">
                            <input type="text" name="search" placeholder="Cari nama..."
                                value="{{ request('search') }}"
                                class="border-gray-300 rounded mr-2 focus:border-blue-500 focus:ring-blue-500">
                            <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-gray-700">
                                Cari
                            </button>
                        </form>
                    </div>

                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Foto</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jabatan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($struktur as $item)
                                    <tr>
                                        <td class="px-6 py-4">
                                            @if($item->foto)
                                                <img src="{{ asset($item->foto) }}" class="w-16 h-16 rounded object-cover">
                                            @else
                                                <div class="w-16 h-16 bg-gray-200 flex items-center justify-center rounded">
                                                    <span class="text-xs text-gray-500">No Image</span>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">{{ $item->nama }}</td>
                                        <td class="px-6 py-4">{{ $item->jabatan }}</td>
                                        <td class="px-6 py-4">
                                            <a href="{{ route('admin.struktur.edit', $item) }}" class="text-yellow-600 hover:underline mr-2">Edit</a>
                                            <form action="{{ route('admin.struktur.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus anggota ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4">Tidak ada data</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $struktur->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
