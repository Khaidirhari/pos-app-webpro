<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            ➕ {{ __('Tambah Pelanggan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('customers.store') }}" method="POST">
                        @csrf

                        <!-- Nama -->
                        <div class="mb-6">
                            <label for="name" class="block mb-2 font-semibold">Nama Pelanggan <span class="text-red-600">*</span></label>
                            <input type="text" id="name" name="name" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror" placeholder="Masukkan nama pelanggan" value="{{ old('name') }}" required>
                            @error('name')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="mb-6">
                            <label for="email" class="block mb-2 font-semibold">Email <span class="text-red-600">*</span></label>
                            <input type="email" id="email" name="email" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror" placeholder="email@example.com" value="{{ old('email') }}" required>
                            @error('email')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Telepon -->
                        <div class="mb-6">
                            <label for="phone" class="block mb-2 font-semibold">Telepon <span class="text-red-600">*</span></label>
                            <input type="text" id="phone" name="phone" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('phone') border-red-500 @enderror" placeholder="08XXXXXXXXXX" value="{{ old('phone') }}" required>
                            @error('phone')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Alamat -->
                        <div class="mb-6">
                            <label for="address" class="block mb-2 font-semibold">Alamat <span class="text-red-600">*</span></label>
                            <textarea id="address" name="address" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('address') border-red-500 @enderror" rows="3" placeholder="Masukkan alamat lengkap" required>{{ old('address') }}</textarea>
                            @error('address')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Kota & Provinsi -->
                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div>
                                <label for="city" class="block mb-2 font-semibold">Kota <span class="text-red-600">*</span></label>
                                <input type="text" id="city" name="city" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('city') border-red-500 @enderror" placeholder="Nama kota" value="{{ old('city') }}" required>
                                @error('city')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="province" class="block mb-2 font-semibold">Provinsi <span class="text-red-600">*</span></label>
                                <input type="text" id="province" name="province" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('province') border-red-500 @enderror" placeholder="Nama provinsi" value="{{ old('province') }}" required>
                                @error('province')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Kode Pos -->
                        <div class="mb-6">
                            <label for="postal_code" class="block mb-2 font-semibold">Kode Pos <span class="text-red-600">*</span></label>
                            <input type="text" id="postal_code" name="postal_code" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('postal_code') border-red-500 @enderror" placeholder="12345" value="{{ old('postal_code') }}" required>
                            @error('postal_code')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tipe Pelanggan -->
                        <div class="mb-6">
                            <label for="customer_type" class="block mb-2 font-semibold">Tipe Pelanggan <span class="text-red-600">*</span></label>
                            <select id="customer_type" name="customer_type" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('customer_type') border-red-500 @enderror" required>
                                <option value="">-- Pilih Tipe --</option>
                                <option value="retail" {{ old('customer_type') == 'retail' ? 'selected' : '' }}>Retail</option>
                                <option value="wholesale" {{ old('customer_type') == 'wholesale' ? 'selected' : '' }}>Wholesale</option>
                            </select>
                            @error('customer_type')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Limit Kredit -->
                        <div class="mb-6">
                            <label for="credit_limit" class="block mb-2 font-semibold">Limit Kredit <span class="text-red-600">*</span></label>
                            <input type="number" id="credit_limit" name="credit_limit" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('credit_limit') border-red-500 @enderror" placeholder="0" value="{{ old('credit_limit', 0) }}" step="1" min="0" required>
                            @error('credit_limit')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Status Aktif -->
                        <div class="mb-6">
                            <label class="flex items-center">
                                <input type="checkbox" name="is_active" value="1" class="rounded" checked>
                                <span class="ml-2">Pelanggan Aktif</span>
                            </label>
                        </div>

                        <!-- Tombol -->
                        <div class="flex gap-4">
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold">
                                Simpan Pelanggan
                            </button>
                            <a href="{{ route('customers.index') }}" class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition font-semibold">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
