<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                💳 {{ __('Cashier Dashboard') }}
            </h2>
            <span class="bg-blue-500 text-white px-4 py-2 rounded-full text-sm font-bold">Cashier</span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Quick Stats -->
            <div class="flex items-center overflow-x-auto gap-4 mb-6">
                <div class="flex-1 min-w-[140px] bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-lg shadow p-6">
                    <p class="text-sm opacity-90">Today Transactions</p>
                    <p class="text-3xl font-bold">{{ $todayTransactions }}</p>
                </div>
                <div class="flex-1 min-w-[140px] bg-gradient-to-br from-green-500 to-green-600 text-white rounded-lg shadow p-6">
                    <p class="text-sm opacity-90">Today Revenue</p>
                    <p class="text-2xl font-bold">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
                </div>
                <div class="flex-1 min-w-[140px] bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-lg shadow p-6">
                    <p class="text-sm opacity-90">This Month Revenue</p>
                    <p class="text-2xl font-bold">Rp {{ number_format($thisMonthRevenue, 0, ',', '.') }}</p>
                </div>
                <div class="flex-1 min-w-[140px] bg-gradient-to-br from-orange-500 to-orange-600 text-white rounded-lg shadow p-6">
                    <p class="text-sm opacity-90">My Transactions</p>
                    <p class="text-3xl font-bold">{{ $myTransactions }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Recent Transactions (Larger) -->
                <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">📋 Transaksi Saya</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-100 dark:bg-gray-700">
                                <tr>
                                    <th class="text-left py-3 px-3 font-semibold">No Transaksi</th>
                                    <th class="text-left py-3 px-3 font-semibold">Pelanggan</th>
                                    <th class="text-left py-3 px-3 font-semibold">Total</th>
                                    <th class="text-left py-3 px-3 font-semibold">Waktu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentTransactions as $trx)
                                    <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="py-3 px-3 font-medium text-blue-600">{{ $trx->transaction_number }}</td>
                                        <td class="py-3 px-3">{{ $trx->customer->name ?? 'Walk-in' }}</td>
                                        <td class="py-3 px-3 font-semibold">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                                        <td class="py-3 px-3 text-xs text-gray-500">{{ $trx->created_at->format('H:i') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-6 text-center text-gray-500">Tidak ada transaksi</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Low Stock Alert -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">⚠️ Stock Rendah</h3>
                    <div class="space-y-3">
                        @forelse ($lowStockProducts as $product)
                            <div class="p-3 border-l-4 border-red-500 bg-red-50 dark:bg-gray-700 rounded">
                                <p class="font-semibold text-gray-900 dark:text-gray-100 text-sm">{{ $product->name }}</p>
                                <p class="text-xs text-gray-600 dark:text-gray-400">
                                    Stock: <span class="font-bold text-red-600">{{ $product->stock }}</span> (Min: {{ $product->reorder_level }})
                                </p>
                            </div>
                        @empty
                            <p class="text-gray-500 text-sm text-center py-6">✅ Semua produk ada stock</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Quick Action Button -->
            <div class="mt-6">
                <a href="{{ route('categories.index') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg shadow transition">
                    ➕ Kelola Kategori & Produk
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
