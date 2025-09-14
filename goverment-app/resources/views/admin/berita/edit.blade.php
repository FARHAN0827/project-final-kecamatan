<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Berita') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">
                <form method="POST" action="{{ route('admin.berita.update', $beritum->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Judul --}}
                    <div class="mb-4">
                        <label for="judul" class="block text-sm font-medium text-gray-700">Judul Berita</label>
                        <input type="text" name="judul" id="judul" value="{{ old('judul', $beritum->judul) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        @error('judul')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Slug (readonly informasi saja) --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Slug (Auto-generate)</label>
                        <input type="text" value="{{ $beritum->slug }}" readonly
                               class="mt-1 block w-full bg-gray-100 rounded-md border border-gray-300 shadow-sm sm:text-sm text-gray-600">
                    </div>

                    {{-- Konten --}}
                    <div class="mb-4">
                        <label for="konten" class="block text-sm font-medium text-gray-700">Isi Berita</label>
                        <textarea name="konten" id="konten" rows="10"
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">{{ old('konten', $beritum->konten) }}</textarea>
                        @error('konten')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Gambar Saat Ini --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Gambar Saat Ini</label>
                        @if($beritum->gambar)
                            <img src="{{ asset('storage/'. $beritum->gambar) }}" alt="Current Image" class="mt-2 h-32 w-auto object-cover rounded">
                        @else
                            <p class="mt-1 text-sm text-gray-500">Tidak ada gambar</p>
                        @endif
                    </div>

                    {{-- Ganti Gambar --}}
                    <div class="mb-4">
                        <label for="gambar" class="block text-sm font-medium text-gray-700">Ganti Gambar</label>
                        <input type="file" name="gambar" id="gambar" class="mt-1 block w-full text-sm text-gray-500
                            file:mr-4 file:py-2 file:px-4
                            file:rounded-md file:border-0
                            file:text-sm file:font-semibold
                            file:bg-blue-50 file:text-blue-700
                            hover:file:bg-blue-100">
                        @error('gambar')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div class="mb-4">
                        <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                        <select name="status" id="status"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                            <option value="draft" {{ old('status', $beritum->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ old('status', $beritum->status) == 'published' ? 'selected' : '' }}>Published</option>
                        </select>
                        @error('status')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>


                    {{-- Tombol Aksi --}}
                    <div class="flex items-center justify-end mt-6">
                        <a href="{{ route('admin.berita.index') }}"
                           class="inline-flex items-center px-4 py-2 bg-gray-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-600 active:bg-gray-700 focus:outline-none focus:border-gray-900 focus:ring focus:ring-gray-300 transition mr-2">
                            Batal
                        </a>
                        <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-800 focus:outline-none focus:border-blue-900 focus:ring focus:ring-blue-300 transition">
                            Update Berita
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>