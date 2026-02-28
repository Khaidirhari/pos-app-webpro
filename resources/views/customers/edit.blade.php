<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            ✏️ {{ __('Edit Pelanggan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('customers.update', $customer->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Nama -->
                        <div class="mb-6">
                            <label for="name" class="block mb-2 font-semibold">Nama Pelanggan <span class="text-red-600">*</span></label>
                            <input type="text" id="name" name="name" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror" value="{{ old('name', $customer->name) }}" required>
                            @error('name')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="mb-6">
                            <label for="email" class="block mb-2 font-semibold">Email <span class="text-red-600">*</span></label>
                            <input type="email" id="email" name="email" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror" value="{{ old('email', $customer->email) }}" required>
                            @error('email')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Telepon -->
                        <div class="mb-6">
                            <label for="phone" class="block mb-2 font-semibold">Telepon <span class="text-red-600">*</span></label>
                            <input type="text" id="phone" name="phone" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('phone') border-red-500 @enderror" value="{{ old('phone', $customer->phone) }}" required>
                            @error('phone')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Alamat -->
                        <div class="mb-6">
                            <label for="address" class="block mb-2 font-semibold">Alamat <span class="text-red-600">*</span></label>
                            <textarea id="address" name="address" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('address') border-red-500 @enderror" rows="3" required>{{ old('address', $customer->address) }}</textarea>
                            @error('address')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Kota & Provinsi -->
                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div>
                                <label for="city" class="block mb-2 font-semibold">Kota <span class="text-red-600">*</span></label>
                                <input type="text" id="city" name="city" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('city') border-red-500 @enderror" value="{{ old('city', $customer->city) }}" required>
                                @error('city')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="province" class="block mb-2 font-semibold">Provinsi <span class="text-red-600">*</span></label>
                                <input type="text" id="province" name="province" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('province') border-red-500 @enderror" value="{{ old('province', $customer->province) }}" required>
                                @error('province')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Kode Pos -->
                        <div class="mb-6">
                            <label for="postal_code" class="block mb-2 font-semibold">Kode Pos <span class="text-red-600">*</span></label>
                            <input type="text" id="postal_code" name="postal_code" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('postal_code') border-red-500 @enderror" value="{{ old('postal_code', $customer->postal_code) }}" required>
                            @error('postal_code')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tipe Pelanggan -->
                        <div class="mb-6">
                            <label for="customer_type" class="block mb-2 font-semibold">Tipe Pelanggan <span class="text-red-600">*</span></label>
                            <select id="customer_type" name="customer_type" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('customer_type') border-red-500 @enderror" required>
                                <option value="retail" {{ old('customer_type', $customer->customer_type) == 'retail' ? 'selected' : '' }}>Retail</option>
                                <option value="wholesale" {{ old('customer_type', $customer->customer_type) == 'wholesale' ? 'selected' : '' }}>Wholesale</option>
                            </select>
                            @error('customer_type')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Limit Kredit -->
                        <div class="mb-6">
                            <label for="credit_limit" class="block mb-2 font-semibold">Limit Kredit <span class="text-red-600">*</span></label>
                            <input type="number" id="credit_limit" name="credit_limit" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('credit_limit') border-red-500 @enderror" value="{{ old('credit_limit', $customer->credit_limit) }}" step="1" min="0" required>
                            @error('credit_limit')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Status Aktif -->
                        <div class="mb-6">
                            <label class="flex items-center">
                                <input type="checkbox" name="is_active" value="1" class="rounded" {{ old('is_active', $customer->is_active) ? 'checked' : '' }}>
                                <span class="ml-2">Pelanggan Aktif</span>
                            </label>
                        </div>

                        <!-- Tombol -->
                        <div class="flex gap-4">
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold">
                                Update Pelanggan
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
