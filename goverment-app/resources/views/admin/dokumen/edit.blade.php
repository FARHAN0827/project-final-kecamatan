<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Dokumen') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">
                <form method="POST" action="{{ route('admin.dokumen.update', $dokumen) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="judul" class="block text-sm font-medium text-gray-700">Judul Dokumen</label>
                        <input type="text" name="judul" id="judul" value="{{ old('judul', $dokumen->judul) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        @error('judul')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="jenis" class="block text-sm font-medium text-gray-700">Jenis Dokumen</label>
                        <select name="jenis" id="jenis" class="w-full border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">-- Pilih Jenis --</option>
                            <option value="produk_hukum" {{ old('jenis', $dokumen->jenis) == 'produk_hukum' ? 'selected' : '' }}>Produk Hukum</option>
                            <option value="sop" {{ old('jenis', $dokumen->jenis) == 'sop' ? 'selected' : '' }}>SOP</option>
                            <option value="lainnya" {{ old('jenis', $dokumen->jenis) == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('jenis')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">File Saat Ini</label>
                        @if($dokumen->file_path)
                            <a href="{{ Storage::url($dokumen->file_path) }}" target="_blank" class="text-blue-600 underline">Lihat Dokumen</a>
                        @else
                            <p class="text-sm text-gray-500">Tidak ada file</p>
                        @endif
                    </div>

                    <div class="mb-4">
                        <label for="file_path" class="block text-sm font-medium text-gray-700">Ganti File</label>
                        <input type="file" name="file_path" id="file_path" accept=".pdf,.doc,.docx"
                               class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4
                               file:rounded-md file:border-0 file:text-sm file:font-semibold
                               file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        @error('file_path')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end mt-6">
                        <a href="{{ route('admin.dokumen.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600 mr-2">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Update Dokumen</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>