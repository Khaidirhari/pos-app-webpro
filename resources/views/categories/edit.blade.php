<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Edit Kategori') }}
            </h2>
            <a href="{{ route('categories.index') }}" class="text-blue-600 hover:text-blue-900">
                {{ __('Kembali') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <form action="{{ route('categories.update', $category) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="name" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Nama Kategori</label>
                        <input type="text" name="name" id="name" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" 
                               value="{{ old('name', $category->name) }}" placeholder="Masukkan nama kategori" required>
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="slug" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Slug</label>
                        <input type="text" name="slug" id="slug" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" 
                               value="{{ old('slug', $category->slug) }}" placeholder="Contoh: elektronik, pakaian" required>
                        <p class="text-gray-500 dark:text-gray-400 text-xs mt-1">* Akan otomatis diisi dari nama kategori</p>
                        @error('slug')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="description" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Deskripsi</label>
                        <textarea name="description" id="description" rows="4" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" 
                                  placeholder="Masukkan deskripsi kategori">{{ old('description', $category->description) }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="image" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Gambar</label>
                        
                        <!-- Current Image -->
                        @if ($category->image)
                            <div class="mb-3">
                                <p class="text-sm text-gray-700 dark:text-gray-300 mb-2">Gambar saat ini:</p>
                                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="h-48 w-48 object-cover rounded border border-gray-300">
                            </div>
                        @endif

                        <input type="file" name="image" id="image" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" 
                               accept="image/*">
                        <p class="text-gray-500 dark:text-gray-400 text-xs mt-1">* Format: JPG, PNG, GIF (Maksimal 2MB)</p>
                        
                        <!-- Image Preview for new upload -->
                        <div id="image-preview-container" style="display:none;" class="mt-4">
                            <p class="text-sm text-gray-700 dark:text-gray-300 mb-2">Preview gambar baru:</p>
                            <img id="image-preview" src="" alt="Preview" class="h-48 w-48 object-cover rounded border border-gray-300">
                            <button type="button" id="remove-image-btn" class="mt-2 text-red-600 hover:text-red-900 text-sm font-medium">
                                Hapus Gambar Baru
                            </button>
                        </div>

                        @error('image')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="sort_order" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Urutan</label>
                        <input type="number" name="sort_order" id="sort_order" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" 
                               value="{{ old('sort_order', $category->sort_order) }}" min="0">
                        @error('sort_order')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6 flex items-center">
                        <input type="checkbox" name="is_active" id="is_active" class="w-4 h-4 text-blue-600" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                        <label for="is_active" class="ml-2 text-gray-700 dark:text-gray-300 text-sm font-medium">Aktif</label>
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            {{ __('Update') }}
                        </button>
                        <a href="{{ route('categories.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            {{ __('Batal') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Auto-slug generation
        document.getElementById('name').addEventListener('input', function() {
            const name = this.value;
            const slug = name.toLowerCase()
                .trim()
                .replace(/[^\w\s-]/g, '')
                .replace(/[\s_-]+/g, '-')
                .replace(/^-+|-+$/g, '');
            document.getElementById('slug').value = slug;
        });

        // Image preview
        const imageInput = document.getElementById('image');
        const imagePreview = document.getElementById('image-preview');
        const imagePreviewContainer = document.getElementById('image-preview-container');
        const removeImageBtn = document.getElementById('remove-image-btn');

        imageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    imagePreview.src = event.target.result;
                    imagePreviewContainer.style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        });

        removeImageBtn.addEventListener('click', function(e) {
            e.preventDefault();
            imageInput.value = '';
            imagePreviewContainer.style.display = 'none';
        });
    </script>
</x-app-layout>
