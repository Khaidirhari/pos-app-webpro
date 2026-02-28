<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            ✏️ {{ __('Edit Produk') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Nama Produk -->
                        <div class="mb-6">
                            <label for="name" class="block mb-2 font-semibold">Nama Produk <span class="text-red-600">*</span></label>
                            <input type="text" id="name" name="name" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror" value="{{ old('name', $product->name) }}" required>
                            @error('name')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Kategori -->
                        <div class="mb-6">
                            <label for="category_id" class="block mb-2 font-semibold">Kategori <span class="text-red-600">*</span></label>
                            <select id="category_id" name="category_id" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('category_id') border-red-500 @enderror" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- SKU -->
                        <div class="mb-6">
                            <label for="sku" class="block mb-2 font-semibold">SKU <span class="text-red-600">*</span></label>
                            <input type="text" id="sku" name="sku" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('sku') border-red-500 @enderror" value="{{ old('sku', $product->sku) }}" required>
                            @error('sku')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Slug -->
                        <div class="mb-6">
                            <label for="slug" class="block mb-2 font-semibold">Slug <span class="text-red-600">*</span></label>
                            <input type="text" id="slug" name="slug" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('slug') border-red-500 @enderror" value="{{ old('slug', $product->slug) }}" required>
                            @error('slug')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Deskripsi -->
                        <div class="mb-6">
                            <label for="description" class="block mb-2 font-semibold">Deskripsi</label>
                            <textarea id="description" name="description" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" rows="4">{{ old('description', $product->description) }}</textarea>
                            @error('description')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Harga -->
                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div>
                                <label for="price" class="block mb-2 font-semibold">Harga Jual <span class="text-red-600">*</span></label>
                                <input type="number" id="price" name="price" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('price') border-red-500 @enderror" value="{{ old('price', $product->price) }}" step="1" min="0" required>
                                @error('price')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="cost" class="block mb-2 font-semibold">Harga Pokok <span class="text-red-600">*</span></label>
                                <input type="number" id="cost" name="cost" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('cost') border-red-500 @enderror" value="{{ old('cost', $product->cost) }}" step="1" min="0" required>
                                @error('cost')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Stok -->
                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div>
                                <label for="stock" class="block mb-2 font-semibold">Stok <span class="text-red-600">*</span></label>
                                <input type="number" id="stock" name="stock" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('stock') border-red-500 @enderror" value="{{ old('stock', $product->stock) }}" min="0" required>
                                @error('stock')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="reorder_level" class="block mb-2 font-semibold">Min. Stok <span class="text-red-600">*</span></label>
                                <input type="number" id="reorder_level" name="reorder_level" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('reorder_level') border-red-500 @enderror" value="{{ old('reorder_level', $product->reorder_level) }}" min="0" required>
                                @error('reorder_level')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Gambar Saat Ini -->
                        @if($product->image)
                            <div class="mb-6">
                                <p class="text-sm font-semibold mb-2">Gambar Saat Ini:</p>
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-48 w-48 object-cover rounded">
                            </div>
                        @endif

                        <!-- Gambar Baru -->
                        <div class="mb-6">
                            <label for="image" class="block mb-2 font-semibold">Ganti Gambar Produk</label>
                            <input type="file" id="image" name="image" accept="image/*" class="w-full px-4 py-2 border dark:border-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('image') border-red-500 @enderror">
                            <p class="text-gray-500 text-sm mt-1">Format: JPG, PNG, GIF (Max: 2MB)</p>
                            @error('image')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                            
                            <!-- Image Preview -->
                            <div id="imagePreview" class="mt-4 hidden">
                                <p class="text-sm font-semibold mb-2">Preview Gambar Baru:</p>
                                <img id="previewImg" src="" alt="Preview" class="h-48 w-48 object-cover rounded">
                                <button type="button" id="removeImage" class="mt-2 text-red-600 hover:text-red-800 font-semibold">× Hapus Gambar</button>
                            </div>
                        </div>

                        <!-- Status Aktif -->
                        <div class="mb-6">
                            <label class="flex items-center">
                                <input type="checkbox" name="is_active" value="1" class="rounded" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                                <span class="ml-2">Produk Aktif</span>
                            </label>
                        </div>

                        <!-- Tombol -->
                        <div class="flex gap-4">
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold">
                                Update Produk
                            </button>
                            <a href="{{ route('products.index') }}" class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition font-semibold">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto-generate slug
        document.getElementById('name').addEventListener('input', function() {
            const name = this.value;
            const slug = name.toLowerCase()
                .trim()
                .replace(/[^\w\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
            document.getElementById('slug').value = slug;
        });

        // Image preview
        document.getElementById('image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    document.getElementById('previewImg').src = event.target.result;
                    document.getElementById('imagePreview').classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }
        });

        // Remove image
        document.getElementById('removeImage').addEventListener('click', function() {
            document.getElementById('image').value = '';
            document.getElementById('imagePreview').classList.add('hidden');
        });
    </script>
</x-app-layout>
