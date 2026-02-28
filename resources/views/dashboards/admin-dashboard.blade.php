<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                🎯 {{ __('Admin Dashboard') }}
            </h2>
            <span class="bg-red-500 text-white px-4 py-2 rounded-full text-sm font-bold">Admin</span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Top Statistics Row -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-4 mb-6">
            </div>
                <!-- Top Statistics Row - Horizontal Layout -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow mb-6 overflow-hidden">
                    <div class="flex items-center overflow-x-auto">
                        <!-- Total Users -->
                        <div class="flex-1 min-w-[120px] p-4 lg:p-6">
                            <p class="text-left text-gray-500 dark:text-gray-400 text-xs lg:text-sm font-medium">Total Users</p>
                            <p class="text-left text-2xl lg:text-3xl font-bold text-blue-600 mt-1">{{ $totalUsers }}</p>
                        </div>
                        <!-- Kategori -->
                        <div class="flex-1 min-w-[120px] p-4 lg:p-6">
                            <p class="text-left text-gray-500 dark:text-gray-400 text-xs lg:text-sm font-medium">Kategori</p>
                            <p class="text-left text-2xl lg:text-3xl font-bold text-purple-600 mt-1">{{ $totalCategories }}</p>
                        </div>
                        <!-- Produk -->
                        <div class="flex-1 min-w-[120px] p-4 lg:p-6">
                            <p class="text-left text-gray-500 dark:text-gray-400 text-xs lg:text-sm font-medium">Produk</p>
                            <p class="text-left text-2xl lg:text-3xl font-bold text-green-600 mt-1">{{ $totalProducts }}</p>
                        </div>
                        <!-- Pelanggan -->
                        <div class="flex-1 min-w-[120px] p-4 lg:p-6">
                            <p class="text-left text-gray-500 dark:text-gray-400 text-xs lg:text-sm font-medium">Pelanggan</p>
                            <p class="text-left text-2xl lg:text-3xl font-bold text-yellow-600 mt-1">{{ $totalCustomers }}</p>
                        </div>
                        <!-- Transaksi -->
                        <div class="flex-1 min-w-[120px] p-4 lg:p-6">
                            <p class="text-left text-gray-500 dark:text-gray-400 text-xs lg:text-sm font-medium">Transaksi</p>
                            <p class="text-left text-2xl lg:text-3xl font-bold text-indigo-600 mt-1">{{ $totalTransactions }}</p>
                        </div>
                        <!-- Pending -->
                        <div class="flex-1 min-w-[120px] p-4 lg:p-6">
                            <p class="text-left text-gray-500 dark:text-gray-400 text-xs lg:text-sm font-medium">Pending</p>
                            <p class="text-left text-2xl lg:text-3xl font-bold text-red-600 mt-1">{{ $pendingTransactions }}</p>
                        </div>
                    </div>
                </div>

            <!-- Revenue Card -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-8 mb-6">
                <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-2">Total Revenue</h3>
                <p class="text-4xl font-bold text-green-600">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                <p class="text-gray-500 dark:text-gray-400 text-sm mt-2">Dari transaksi yang completed</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <!-- Recent Transactions -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">📊 Transaksi Terbaru</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="border-b dark:border-gray-700">
                                <tr>
                                    <th class="text-left py-2 px-2">No</th>
                                    <th class="text-left py-2 px-2">Kasir</th>
                                    <th class="text-left py-2 px-2">Total</th>
                                    <th class="text-left py-2 px-2">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentTransactions as $trx)
                                    <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="py-2 px-2 font-medium">{{ $loop->iteration }}</td>
                                        <td class="py-2 px-2">{{ $trx->user->name }}</td>
                                        <td class="py-2 px-2">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                                        <td class="py-2 px-2">
                                            <span class="px-2 py-1 text-xs rounded-full
                                                {{ $trx->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                                {{ ucfirst($trx->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-4 text-center text-gray-500">Tidak ada transaksi</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Top Customers -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">👥 Top Pelanggan</h3>
                    <div class="space-y-3">
                        @forelse ($topCustomers as $customer)
                            <div class="flex justify-between items-center p-3 border-b dark:border-gray-700">
                                <div>
                                    <p class="font-semibold text-gray-900 dark:text-gray-100">{{ $customer->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $customer->customer_type }}</p>
                                </div>
                                <p class="text-red-600 font-bold">Rp {{ number_format($customer->outstanding_balance, 0, ',', '.') }}</p>
                            </div>
                        @empty
                            <p class="text-gray-500 text-center py-4">Tidak ada pelanggan</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Categories List -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">📁 Kategori</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4">
                    @forelse ($categories as $category)
                        <div class="p-4 border dark:border-gray-700 rounded-lg hover:shadow-lg transition">
                            @if ($category->image)
                                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" 
                                     class="w-full h-24 object-cover rounded mb-2">
                            @endif
                            <p class="font-semibold text-gray-900 dark:text-gray-100">{{ $category->name }}</p>
                            <p class="text-xs text-gray-500">Order: {{ $category->sort_order }}</p>
                        </div>
                    @empty
                        <p class="text-gray-500 col-span-full text-center">Tidak ada kategori</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
