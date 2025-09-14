<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Kegiatan: {{ $kegiatan->nama_kegiatan }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            {{-- Card Detail Kegiatan --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                {{-- Gambar Utama --}}
                @if ($kegiatan->gambar)
                    <img src="{{ asset('storage/' . $kegiatan->gambar) }}" alt="{{ $kegiatan->nama_kegiatan }}"
                         class="w-full h-64 object-cover rounded-lg mb-4">
                @endif

                {{-- Info Kegiatan --}}
                <h1 class="text-2xl font-bold mb-2">{{ $kegiatan->nama_kegiatan }}</h1>
                <p class="text-gray-600 mb-4">{{ $kegiatan->deskripsi }}</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <p class="text-sm text-gray-500">Tanggal</p>
                        <p class="font-medium">{{ \Carbon\Carbon::parse($kegiatan->tanggal)->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Waktu</p>
                        <p class="font-medium">{{ $kegiatan->waktu }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Lokasi</p>
                        <p class="font-medium">{{ $kegiatan->lokasi }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Dibuat oleh</p>
                        <p class="font-medium">{{ $kegiatan->user->name ?? '-' }}</p>
                    </div>
                </div>

                {{-- Galeri Media --}}
                <h2 class="text-lg font-semibold mb-3">Galeri Kegiatan</h2>
                @if ($media->count())
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                        @foreach ($media as $item)
                            <div class="bg-gray-50 rounded-lg shadow">
                                <img src="{{ asset('storage/' . $item->file_path) }}" 
                                     alt="Media {{ $loop->iteration }}" 
                                     class="w-full h-40 object-cover rounded-t-lg">
                                <div class="p-2">
                                    <p class="text-sm text-gray-500 truncate">{{ $item->judul ?? 'Tanpa keterangan' }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Pagination --}}
                    <div class="mt-4">
                        {{ $media->links() }}
                    </div>
                @else
                    <p class="text-gray-500">Belum ada media yang diunggah untuk kegiatan ini.</p>
                @endif

                {{-- Tombol Aksi --}}
                <div class="mt-6 flex gap-2">
                    <a href="{{ route('admin.kegiatan.index') }}"
                       class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">Kembali</a>
                    <a href="{{ route('admin.kegiatan.edit', $kegiatan) }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Edit</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>