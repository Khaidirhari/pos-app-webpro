<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Detail Kategori') }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('categories.edit', $category) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded text-sm">
                    {{ __('Edit') }}
                </a>
                <a href="{{ route('categories.index') }}" class="text-blue-600 hover:text-blue-900">
                    {{ __('Kembali') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <!-- Image -->
                @if ($category->image)
                    <div class="mb-6">
                        <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="w-full h-64 object-cover rounded border border-gray-300">
                    </div>
                @endif

                <!-- Category Details -->
                <div class="space-y-4">
                    <div>
                        <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">{{ __('Nama Kategori') }}</p>
                        <p class="text-gray-900 dark:text-gray-100 text-lg font-semibold">{{ $category->name }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">{{ __('Slug') }}</p>
                        <p class="text-gray-900 dark:text-gray-100">{{ $category->slug }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">{{ __('Status') }}</p>
                        <span class="px-3 py-1 text-xs font-semibold rounded-full 
                            {{ $category->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $category->is_active ? __('Aktif') : __('Tidak Aktif') }}
                        </span>
                    </div>

                    <div>
                        <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">{{ __('Urutan') }}</p>
                        <p class="text-gray-900 dark:text-gray-100">{{ $category->sort_order }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">{{ __('Deskripsi') }}</p>
                        <p class="text-gray-900 dark:text-gray-100 mt-1">{{ $category->description ?? '-' }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">{{ __('Jumlah Produk') }}</p>
                        <p class="text-gray-900 dark:text-gray-100 text-lg font-semibold">{{ $category->products()->count() }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">{{ __('Dibuat') }}</p>
                        <p class="text-gray-900 dark:text-gray-100">{{ $category->created_at->format('d/m/Y H:i') }}</p>
                    </div>

                    @if ($category->updated_at != $category->created_at)
                        <div>
                            <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">{{ __('Diperbarui') }}</p>
                            <p class="text-gray-900 dark:text-gray-100">{{ $category->updated_at->format('d/m/Y H:i') }}</p>
                        </div>
                    @endif
                </div>

                <!-- Delete Button -->
                <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <form action="{{ route('categories.destroy', $category) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded"
                                onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
                            {{ __('Hapus Kategori') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
