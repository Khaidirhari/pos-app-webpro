<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                👤 {{ __('Staff Dashboard') }}
            </h2>
            <span class="bg-green-500 text-white px-4 py-2 rounded-full text-sm font-bold">Staff</span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Summary Stats (Read Only) -->
            <div class="flex items-center overflow-x-auto gap-4 mb-6">
                <div class="flex-1 min-w-[140px] bg-gradient-to-br from-indigo-500 to-indigo-600 text-white rounded-lg shadow p-6">
                    <p class="text-sm opacity-90">Total Kategori</p>
                    <p class="text-3xl font-bold">{{ $totalCategories }}</p>
                </div>
                <div class="flex-1 min-w-[140px] bg-gradient-to-br from-cyan-500 to-cyan-600 text-white rounded-lg shadow p-6">
                    <p class="text-sm opacity-90">Total Produk</p>
                    <p class="text-3xl font-bold">{{ $totalProducts }}</p>
                </div>
                <div class="flex-1 min-w-[140px] bg-gradient-to-br from-emerald-500 to-emerald-600 text-white rounded-lg shadow p-6">
                    <p class="text-sm opacity-90">Produk Aktif</p>
                    <p class="text-3xl font-bold">{{ $activeProducts }}</p>
                </div>
                <div class="flex-1 min-w-[140px] bg-gradient-to-br from-red-500 to-red-600 text-white rounded-lg shadow p-6">
                    <p class="text-sm opacity-90">Stock Rendah</p>
                    <p class="text-3xl font-bold">{{ count($lowStockProducts) }}</p>
                </div>
            </div>

            <!-- Products Table -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">📦 Daftar Produk</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-100 dark:bg-gray-700">
                            <tr>
                                <th class="text-left py-3 px-3 font-semibold">Produk</th>
                                <th class="text-left py-3 px-3 font-semibold">Kategori</th>
                                <th class="text-left py-3 px-3 font-semibold">Harga</th>
                                <th class="text-left py-3 px-3 font-semibold">Stock</th>
                                <th class="text-left py-3 px-3 font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $product)
                                <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="py-3 px-3 font-medium text-gray-900 dark:text-gray-100">{{ $product->name }}</td>
                                    <td class="py-3 px-3">{{ $product->category->name }}</td>
                                    <td class="py-3 px-3 font-semibold">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                    <td class="py-3 px-3">
                                        <span class="px-2 py-1 rounded text-xs font-semibold
                                            {{ $product->stock > $product->reorder_level ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $product->stock }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-3">
                                        <span class="px-2 py-1 rounded-full text-xs font-semibold
                                            {{ $product->is_active ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800' }}">
                                            {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-6 text-center text-gray-500">Tidak ada produk</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Low Stock Warning -->
            @if (count($lowStockProducts) > 0)
                <div class="bg-yellow-50 dark:bg-yellow-900 border-l-4 border-yellow-400 p-6 rounded-lg">
                    <h3 class="text-lg font-bold text-yellow-800 dark:text-yellow-100 mb-4">⚠️ Produk dengan Stock Rendah</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach ($lowStockProducts as $product)
                            <div class="p-4 bg-white dark:bg-gray-800 rounded border-l-4 border-yellow-400">
                                <p class="font-semibold text-gray-900 dark:text-gray-100">{{ $product->name }}</p>
                                <p class="text-sm text-gray-600 dark:text-gray-400">{{ $product->category->name }}</p>
                                <p class="text-sm font-bold text-red-600 mt-2">Stock: {{ $product->stock }} / Min: {{ $product->reorder_level }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Info Message -->
            <div class="mt-6 p-4 bg-blue-50 dark:bg-blue-900 border border-blue-200 dark:border-blue-700 rounded-lg">
                <p class="text-blue-800 dark:text-blue-100 text-sm">
                    ℹ️ Halaman ini hanya untuk melihat informasi. Untuk mengubah data, hubungi administrator atau kasir.
                </p>
            </div>
        </div>
    </div>
</x-app-layout>
