<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Kartu Keluarga') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between mb-4">
                        <a href="{{ route('admin.kartu-keluarga.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-800 focus:outline-none focus:ring focus:ring-blue-300 disabled:opacity-25 transition">
                            Tambah KK
                        </a>
                        <form method="GET" action="{{ route('admin.kartu-keluarga.index') }}" class="flex">
                            <input type="text" name="search" placeholder="Cari No. KK/Nama..." class="border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm mr-2" value="{{ request('search') }}">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring focus:ring-gray-300 disabled:opacity-25 transition">
                                Cari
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
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. KK</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kepala Keluarga</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alamat</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah Anggota</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($kartuKeluarga as $kk)
                                    <tr>
                                        <td class="px-6 py-4">{{ $kk->no_kk }}</td>
                                        <td class="px-6 py-4">{{ $kk->kepala_keluarga }}</td>
                                        <td class="px-6 py-4">{{ $kk->alamat }}, RT {{ $kk->rt }}/RW {{ $kk->rw }}</td>
                                        <td class="px-6 py-4">{{ $kk->warga_count }} orang</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <a href="{{ route('admin.kartu-keluarga.show', $kk->id) }}" class="text-blue-600 hover:text-blue-800 mr-3">Detail</a>
                                            <a href="{{ route('admin.kartu-keluarga.edit', $kk->id) }}" class="text-yellow-600 hover:text-yellow-800 mr-3">Edit</a>
                                            <form action="{{ route('admin.kartu-keluarga.destroy', $kk->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus data KK ini?')">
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
                        {{ $kartuKeluarga->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>