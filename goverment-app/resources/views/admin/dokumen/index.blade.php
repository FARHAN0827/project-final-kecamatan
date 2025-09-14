<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Dokumen') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between mb-4">
                        <a href="{{ route('admin.dokumen.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            + Upload Dokumen
                        </a>
                        <form method="GET" action="{{ route('admin.dokumen.index') }}" class="flex">
                            <input type="text" name="search" placeholder="Cari nama dokumen..."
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
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Dokumen</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">File</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($dokumen as $item)
                                    <tr>
                                        <td class="px-6 py-4">{{ $item->judul }}</td>
                                         <td class="px-4 py-2 capitalize">{{ str_replace('_', ' ', $item->jenis) }}</td>
                                        <td class="px-6 py-4">
                                            <a href="{{ asset('storage/'.$item->file_path) }}" target="_blank" class="text-blue-600 hover:underline">Lihat</a>
                                        </td>
                                        <td class="px-6 py-4">
                                            <a href="{{ route('admin.dokumen.edit', $item) }}" class="text-yellow-600 hover:underline mr-2">Edit</a>
                                            <form action="{{ route('admin.dokumen.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus dokumen ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4">Tidak ada data</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $dokumen->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
