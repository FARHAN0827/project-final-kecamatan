<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Kartu Keluarga') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">

                {{-- Data Kartu Keluarga --}}
                <div class="mb-6">
                    <h3 class="text-lg font-semibold mb-2">Informasi Kartu Keluarga</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <p><strong>No. KK:</strong> {{ $kartuKeluarga->no_kk }}</p>
                            <p><strong>Kepala Keluarga:</strong> {{ $kartuKeluarga->kepala_keluarga }}</p>
                            <p><strong>Alamat:</strong> {{ $kartuKeluarga->alamat }}</p>
                        </div>
                        <div>
                            <p><strong>RT/RW:</strong> {{ $kartuKeluarga->rt }}/{{ $kartuKeluarga->rw }}</p>
                            <p><strong>Kelurahan:</strong> {{ $kartuKeluarga->kelurahan }}</p>
                            <p><strong>Kecamatan:</strong> {{ $kartuKeluarga->kecamatan }}</p>
                            <p><strong>Kabupaten:</strong> {{ $kartuKeluarga->kabupaten }}</p>
                            <p><strong>Provinsi:</strong> {{ $kartuKeluarga->provinsi }}</p>
                            <p><strong>Kode Pos:</strong> {{ $kartuKeluarga->kode_pos }}</p>
                        </div>
                    </div>
                </div>

                {{-- Daftar Anggota --}}
                <div>
                    <h3 class="text-lg font-semibold mb-2">Daftar Anggota Keluarga</h3>
                    @if($warga->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">NIK</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis Kelamin</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal Lahir</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Hubungan Keluarga</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($warga as $anggota)
                                        <tr>
                                            <td class="px-6 py-4">{{ $anggota->nama }}</td>
                                            <td class="px-6 py-4">{{ $anggota->nik }}</td>
                                            <td class="px-6 py-4">{{ ucfirst($anggota->jenis_kelamin) }}</td>
                                            <td class="px-6 py-4">{{ $anggota->tanggal_lahir }}</td>
                                            <td class="px-6 py-4">{{ $anggota->status_perkawinan }}</td>
                                            <td class="px-6 py-4">{{ $anggota->hubungan_keluarga }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- Pagination --}}
                        <div class="mt-4">
                            {{ $warga->links() }}
                        </div>
                    @else
                        <p class="text-gray-500">Belum ada data anggota keluarga.</p>
                    @endif
                </div>

                {{-- Tombol Kembali --}}
                <div class="mt-6">
                    <a href="{{ route('admin.kartu-keluarga.index') }}"
                       class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300 text-sm">
                        Kembali ke Daftar KK
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
