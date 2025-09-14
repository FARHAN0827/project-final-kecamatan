<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Media') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between mb-4">
                        <a href="{{ route('admin.media.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-800 focus:outline-none focus:ring focus:ring-blue-300 disabled:opacity-25 transition">
                            Upload Media
                        </a>
                        <form method="GET" action="{{ route('admin.media.index') }}" class="flex">
                            <select name="type" class="border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm mr-2">
                                <option value="">Semua Jenis</option>
                                <option value="foto" {{ request('type') == 'foto' ? 'selected' : '' }}>Foto</option>
                                <option value="video" {{ request('type') == 'video' ? 'selected' : '' }}>Video</option>
                            </select>
                            <input type="text" name="search" placeholder="Cari judul..." class="border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm mr-2" value="{{ request('search') }}">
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

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach ($media as $m)
                            <div class="border rounded-lg overflow-hidden shadow-sm">
                                @if($m->jenis == 'foto')
                                    <img src="{{ asset('storage/'. $m->file_path) }}" class="w-full h-48 object-cover" alt="{{ $m->judul }}">
                                @else
                                    <div class="relative w-full h-48 bg-gray-900 flex items-center justify-center">
                                        <video class="w-full h-full object-cover">
                                            <source src="{{ asset($m->file_path) }}" type="video/mp4">
                                        </video>
                                        <div class="absolute inset-0 flex items-center justify-center">
                                            <svg class="w-16 h-16 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M6.3 2.841A1.5 1.5 0 004 4.11v11.78a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                @endif
                                <div class="p-4">
                                    <h3 class="font-medium text-gray-900">{{ $m->judul }}</h3>
                                    <p class="text-sm text-gray-500 mt-1">{{ $m->jenis == 'foto' ? 'Foto' : 'Video' }}</p>
                                    @if($m->kegiatan)
                                        <p class="text-xs text-gray-500 mt-1">Kegiatan: {{ $m->kegiatan->nama_kegiatan }}</p>
                                    @endif
                                    <div class="mt-3 flex justify-between items-center">
                                        <span class="text-xs text-gray-500">{{ $m->created_at->format('d M Y') }}</span>
                                        <div>
                                            <a href="{{ route('admin.media.edit', $m->id) }}" class="text-yellow-600 hover:text-yellow-800 mr-2">Edit</a>
                                            <form action="{{ route('admin.media.destroy', $m->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus media ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4">
                        {{ $media->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>