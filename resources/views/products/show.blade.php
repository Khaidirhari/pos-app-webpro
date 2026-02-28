<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            📦 {{ __('Detail Produk') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Gambar Produk -->
                        <div class="md:col-span-1">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-64 object-cover rounded-lg shadow">
                            @else
                                <div class="w-full h-64 bg-gray-200 dark:bg-gray-700 rounded-lg flex items-center justify-center">
                                    <span class="text-gray-400">📷 Tidak ada gambar</span>
                                </div>
                            @endif
                        </div>

                        <!-- Informasi Produk -->
                        <div class="md:col-span-2">
                            <!-- Nama -->
                            <div class="mb-4">
                                <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">Nama Produk</p>
                                <h1 class="text-2xl font-bold">{{ $product->name }}</h1>
                            </div>

                            <!-- Kategori & SKU -->
                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div>
                                    <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">Kategori</p>
                                    <span class="px-3 py-1 bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200 rounded text-sm font-semibold">
                                        {{ $product->category->name }}
                                    </span>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">SKU</p>
                                    <p class="text-lg font-semibold">{{ $product->sku }}</p>
                                </div>
                            </div>

                            <!-- Slug -->
                            <div class="mb-4">
                                <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">Slug</p>
                                <p class="font-mono text-sm bg-gray-100 dark:bg-gray-700 px-3 py-2 rounded">{{ $product->slug }}</p>
                            </div>

                            <!-- Status -->
                            <div class="mb-4">
                                <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">Status</p>
                                @if($product->is_active)
                                    <span class="px-3 py-1 bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200 rounded text-sm font-semibold">
                                        ✓ Aktif
                                    </span>
                                @else
                                    <span class="px-3 py-1 bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200 rounded text-sm font-semibold">
                                        ✗ Nonaktif
                                    </span>
                                @endif
                            </div>

                            <!-- Harga -->
                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg">
                                    <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">Harga Jual</p>
                                    <p class="text-2xl font-bold text-blue-600 dark:text-blue-400">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                </div>
                                <div class="bg-green-50 dark:bg-green-900/20 p-4 rounded-lg">
                                    <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">Harga Pokok</p>
                                    <p class="text-2xl font-bold text-green-600 dark:text-green-400">Rp {{ number_format($product->cost, 0, ',', '.') }}</p>
                                </div>
                            </div>

                            <!-- Margin Keuntungan -->
                            @php
                                $margin = $product->price - $product->cost;
                                $marginPercent = $product->cost > 0 ? ($margin / $product->cost * 100) : 0;
                            @endphp
                            <div class="bg-purple-50 dark:bg-purple-900/20 p-4 rounded-lg mb-4">
                                <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">Margin Keuntungan</p>
                                <p class="text-2xl font-bold text-purple-600 dark:text-purple-400">
                                    Rp {{ number_format($margin, 0, ',', '.') }} ({{ round($marginPercent, 2) }}%)
                                </p>
                            </div>

                            <!-- Stok -->
                            <div class="grid grid-cols-2 gap-4">
                                <div class="bg-orange-50 dark:bg-orange-900/20 p-4 rounded-lg">
                                    <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">Stok Saat Ini</p>
                                    <p class="text-2xl font-bold text-orange-600 dark:text-orange-400">{{ $product->stock }}</p>
                                </div>
                                <div class="bg-red-50 dark:bg-red-900/20 p-4 rounded-lg">
                                    <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">Min. Stok</p>
                                    <p class="text-2xl font-bold text-red-600 dark:text-red-400">{{ $product->reorder_level }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    @if($product->description)
                        <div class="mt-8 pt-6 border-t dark:border-gray-700">
                            <h3 class="text-lg font-bold mb-2">Deskripsi Produk</h3>
                            <p class="text-gray-700 dark:text-gray-300 leading-relaxed">{{ $product->description }}</p>
                        </div>
                    @endif

                    <!-- Meta Data -->
                    <div class="mt-8 pt-6 border-t dark:border-gray-700 grid grid-cols-2 md:grid-cols-3 gap-4 text-sm">
                        <div>
                            <p class="font-semibold text-gray-500 dark:text-gray-400">Dibuat pada</p>
                            <p>{{ $product->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-500 dark:text-gray-400">Diperbarui</p>
                            <p>{{ $product->updated_at->format('d M Y, H:i') }}</p>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-500 dark:text-gray-400">ID Produk</p>
                            <p class="font-mono">{{ $product->id }}</p>
                        </div>
                    </div>

                    <!-- Aksi -->
                    <div class="mt-8 pt-6 border-t dark:border-gray-700 flex gap-4">
                        <a href="{{ route('products.edit', $product->id) }}" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold">
                            ✏️ Edit
                        </a>
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-semibold" onclick="return confirm('Yakin hapus produk ini?')">
                                🗑️ Hapus
                            </button>
                        </form>
                        <a href="{{ route('products.index') }}" class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition font-semibold ml-auto">
                            ← Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
