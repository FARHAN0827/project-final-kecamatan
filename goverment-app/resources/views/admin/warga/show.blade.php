<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Warga') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="mb-6">
                        <a href="{{ route('admin.warga.index') }}"
                           class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md 
                           font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 
                           active:bg-gray-900 focus:outline-none focus:ring focus:ring-gray-300 disabled:opacity-25 transition">
                            ← Kembali
                        </a>
                    </div>

                    <table class="min-w-full divide-y divide-gray-200">
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr>
                                <th class="px-6 py-4 text-left font-medium text-gray-500">NIK</th>
                                <td class="px-6 py-4">{{ $warga->nik }}</td>
                            </tr>
                            <tr>
                                <th class="px-6 py-4 text-left font-medium text-gray-500">Nama</th>
                                <td class="px-6 py-4">{{ $warga->nama }}</td>
                            </tr>
                            <tr>
                                <th class="px-6 py-4 text-left font-medium text-gray-500">Tempat, Tanggal Lahir</th>
                                <td class="px-6 py-4">{{ $warga->tempat_lahir }}, {{ \Carbon\Carbon::parse($warga->tanggal_lahir)->format('d-m-Y') }}</td>
                            </tr>
                            <tr>
                                <th class="px-6 py-4 text-left font-medium text-gray-500">Jenis Kelamin</th>
                                <td class="px-6 py-4">{{ $warga->jenis_kelamin }}</td>
                            </tr>
                            <tr>
                                <th class="px-6 py-4 text-left font-medium text-gray-500">Alamat</th>
                                <td class="px-6 py-4">{{ $warga->alamat }}</td>
                            </tr>
                            <tr>
                                <th class="px-6 py-4 text-left font-medium text-gray-500">Agama</th>
                                <td class="px-6 py-4">{{ $warga->agama }}</td>
                            </tr>
                            <tr>
                                <th class="px-6 py-4 text-left font-medium text-gray-500">Status Perkawinan</th>
                                <td class="px-6 py-4">{{ $warga->status_perkawinan }}</td>
                            </tr>
                            <tr>
                                <th class="px-6 py-4 text-left font-medium text-gray-500">Pekerjaan</th>
                                <td class="px-6 py-4">{{ $warga->pekerjaan }}</td>
                            </tr>
                            <tr>
                                <th class="px-6 py-4 text-left font-medium text-gray-500">No. KK</th>
                                <td class="px-6 py-4">{{ $warga->kartuKeluarga->no_kk }}</td>
                            </tr>
                            <tr>
                                <th class="px-6 py-4 text-left font-medium text-gray-500">Kepala Keluarga</th>
                                <td class="px-6 py-4">{{ $warga->kartuKeluarga->kepala_keluarga }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="mt-6 space-x-3">
                        <div class="flex justify-end items-center gap-2">
                            <a href="{{ route('admin.warga.edit', $warga->id) }}"
                            class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md 
                            font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 
                            active:bg-blue-800 focus:outline-none focus:ring focus:ring-blue-300 disabled:opacity-25 transition z-10">
                                Edit
                        </a>

                        <form action="{{ route('admin.warga.destroy', $warga->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data warga ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md 
                                    font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 
                                    active:bg-red-800 focus:outline-none focus:ring focus:ring-red-300 disabled:opacity-25 transition">
                                Hapus
                            </button>
                        </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
