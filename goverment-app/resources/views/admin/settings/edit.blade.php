<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Setting') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">
                <form method="POST" action="{{ route('admin.setting.update', $setting->id) }}">
                    @csrf
                    @method('PUT')

                    {{-- Key --}}
                    <div class="mb-4">
                        <label for="key" class="block text-sm font-medium text-gray-700">Key</label>
                        <input type="text" name="key" id="key" value="{{ old('key', $setting->key) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        @error('key')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Value --}}
                    <div class="mb-4">
                        <label for="value" class="block text-sm font-medium text-gray-700">Value</label>
                        <textarea name="value" id="value" rows="4"
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">{{ old('value', $setting->value) }}</textarea>
                        @error('value')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tombol --}}
                    <div class="flex items-center justify-end mt-6">
                        <a href="{{ route('admin.setting.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600 mr-2">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Update Setting</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
