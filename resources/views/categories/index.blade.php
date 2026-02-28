<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Daftar Kategori') }}
            </h2>
            <a href="{{ route('categories.create') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                {{ __('+ Tambah Kategori') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="border-b dark:border-gray-700">
                                <tr>
                                    <th class="text-left py-3 px-4 font-semibold">{{ __('No') }}</th>
                                    <th class="text-left py-3 px-4 font-semibold">{{ __('Nama') }}</th>
                                    <th class="text-left py-3 px-4 font-semibold">{{ __('Slug') }}</th>
                                    <th class="text-left py-3 px-4 font-semibold">{{ __('Deskripsi') }}</th>
                                    <th class="text-left py-3 px-4 font-semibold">{{ __('Status') }}</th>
                                    <th class="text-left py-3 px-4 font-semibold">{{ __('Urutan') }}</th>
                                    <th class="text-left py-3 px-4 font-semibold">{{ __('Aksi') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($categories as $index => $category)
                                    <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="py-3 px-4">{{ ($categories->currentPage() - 1) * $categories->perPage() + $loop->iteration }}</td>
                                        <td class="py-3 px-4 font-medium">{{ $category->name }}</td>
                                        <td class="py-3 px-4">{{ $category->slug }}</td>
                                        <td class="py-3 px-4 text-xs text-gray-600 dark:text-gray-400">
                                            {{ Str::limit($category->description, 50, '...') }}
                                        </td>
                                        <td class="py-3 px-4">
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                                {{ $category->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ $category->is_active ? __('Aktif') : __('Tidak Aktif') }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-4">{{ $category->sort_order }}</td>
                                        <td class="py-3 px-4">
                                            <div class="flex gap-2 text-sm">
                                                <a href="{{ route('categories.show', $category) }}" class="text-blue-600 hover:text-blue-900 font-medium">
                                                    Lihat
                                                </a>
                                                <a href="{{ route('categories.edit', $category) }}" class="text-yellow-600 hover:text-yellow-900 font-medium">
                                                    Edit
                                                </a>
                                                <form action="{{ route('categories.destroy', $category) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900 font-medium" 
                                                            onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="py-4 px-4 text-center text-gray-500 dark:text-gray-400">
                                            {{ __('Tidak ada data kategori') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-6">
                        {{ $categories->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
