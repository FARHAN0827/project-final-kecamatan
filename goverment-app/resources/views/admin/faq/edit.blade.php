<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit FAQ') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">
                <form method="POST" action="{{ route('admin.faq.update', $faq->id) }}">
                    @csrf
                    @method('PUT')

                    {{-- Pertanyaan --}}
                    <div class="mb-4">
                        <label for="question" class="block text-sm font-medium text-gray-700">Pertanyaan</label>
                        <input type="text" name="pertanyaan" id="question" value="{{ old('pertanyaan', $faq->pertanyaan) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        @error('pertanyaan')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Jawaban --}}
                    <div class="mb-4">
                        <label for="answer" class="block text-sm font-medium text-gray-700">Jawaban</label>
                        <textarea name="jawaban" id="answer" rows="6"
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">{{ old('jawaban', $faq->jawaban) }}</textarea>
                        @error('jawaban')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="flex items-center justify-end mt-6">
                        <a href="{{ route('admin.faq.index') }}"
                           class="inline-flex items-center px-4 py-2 bg-gray-500 rounded-md text-white hover:bg-gray-600 mr-2">
                            Batal
                        </a>
                        <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-blue-600 rounded-md text-white hover:bg-blue-700">
                            Update FAQ
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
