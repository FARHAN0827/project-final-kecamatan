<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Media') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">
                <form method="POST" action="{{ route('admin.media.update', $medium->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Judul --}}
                    <div class="mb-4">
                        <label for="judul" class="block text-sm font-medium text-gray-700">Judul Media</label>
                        <input type="text" name="judul" id="judul" 
                            value="{{ old('judul', $medium->judul) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm 
                                   focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        @error('judul')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Jenis Media --}}
                    <div class="mb-4">
                        <label for="jenis" class="block text-sm font-medium text-gray-700">Jenis Media</label>
                        <select name="jenis" id="jenis"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm 
                                   focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                            <option value="foto" {{ old('jenis', $medium->jenis) == 'foto' ? 'selected' : '' }}>Foto</option>
                            <option value="video" {{ old('jenis', $medium->jenis) == 'video' ? 'selected' : '' }}>Video</option>
                        </select>
                        @error('jenis')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Media Saat Ini --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Media Saat Ini</label>
                        @if($medium->jenis == 'foto')
                            <img src="{{ asset('storage/'. $medium->file_path) }}" 
                                 alt="Current Media" 
                                 class="mt-2 h-32 w-auto object-cover rounded">
                        @else
                            <video controls class="mt-2 w-full h-48 object-cover rounded">
                                <source src="{{ asset($medium->file_path) }}" type="video/mp4">
                                Browser Anda tidak mendukung tag video.
                            </video>
                        @endif
                    </div>

                    {{-- Ganti Media --}}
                    <div class="mb-4">
                        <label for="file" class="block text-sm font-medium text-gray-700">Ganti Media</label>
                        <input type="file" name="file" id="file"
                            class="mt-1 block w-full text-sm text-gray-500
                                   file:mr-4 file:py-2 file:px-4
                                   file:rounded-md file:border-0
                                   file:text-sm file:font-semibold
                                   file:bg-blue-50 file:text-blue-700
                                   hover:file:bg-blue-100">
                        @error('file')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mb-4">
                        <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi (Opsional)</label>
                        <textarea name="deskripsi" id="deskripsi" rows="3"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm 
                                   focus:border-blue-500 focus:ring-blue-500 sm:text-sm">{{ old('deskripsi', $medium->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Kegiatan --}}
                    <div class="mb-4">
                        <label for="kegiatan_id" class="block text-sm font-medium text-gray-700">
                            Kaitkan dengan Kegiatan (Opsional)
                        </label>
                        <select name="kegiatan_id" id="kegiatan_id"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm 
                                   focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                            <option value="">-- Pilih Kegiatan --</option>
                            @foreach($kegiatanList as $kegiatan)
                                <option value="{{ $kegiatan->id }}" 
                                    {{ old('kegiatan_id', $medium->kegiatan_id) == $kegiatan->id ? 'selected' : '' }}>
                                    {{ $kegiatan->nama_kegiatan }}
                                </option>
                            @endforeach
                        </select>
                        @error('kegiatan_id')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tombol Simpan --}}
                    <div class="flex justify-end">
                        <a href="{{ route('admin.media.index') }}" 
                           class="mr-3 px-4 py-2 bg-gray-200 text-gray-800 rounded-md 
                                  hover:bg-gray-300 text-sm">
                            Batal
                        </a>
                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent 
                                   rounded-md font-semibold text-xs text-white uppercase tracking-widest 
                                   hover:bg-blue-700 focus:outline-none focus:ring-2 
                                   focus:ring-blue-500 focus:ring-offset-2">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
