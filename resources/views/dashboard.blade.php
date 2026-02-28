<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 min-h-screen" style="background-image: url('{{ asset('img/dashboard-bg.png') }}'); background-size: cover; background-position: center; background-attachment: fixed;">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-6">
                <!-- Total Categories -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="flex-1">
                            <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">{{ __('Total Kategori') }}</p>
                            <p class="text-3xl font-bold text-gray-900 dark:text-gray-100">{{ $totalCategories }}</p>
                        </div>
                        <div class="text-4xl text-blue-500 opacity-30">📁</div>
                    </div>
                </div>

                <!-- Total Products -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="flex-1">
                            <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">{{ __('Total Produk') }}</p>
                            <p class="text-3xl font-bold text-gray-900 dark:text-gray-100">{{ $totalProducts }}</p>
                        </div>
                        <div class="text-4xl text-green-500 opacity-30">📦</div>
                    </div>
                </div>

                <!-- Total Customers -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="flex-1">
                            <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">{{ __('Total Pelanggan') }}</p>
                            <p class="text-3xl font-bold text-gray-900 dark:text-gray-100">{{ $totalCustomers }}</p>
                        </div>
                        <div class="text-4xl text-purple-500 opacity-30">👥</div>
                    </div>
                </div>

                <!-- Total Transactions -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="flex-1">
                            <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">{{ __('Total Transaksi') }}</p>
                            <p class="text-3xl font-bold text-gray-900 dark:text-gray-100">{{ $totalTransactions }}</p>
                        </div>
                        <div class="text-4xl text-yellow-500 opacity-30">💰</div>
                    </div>
                </div>

                <!-- Total Revenue -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="flex-1">
                            <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">{{ __('Total Pendapatan') }}</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                        </div>
                        <div class="text-4xl text-red-500 opacity-30">📊</div>
                    </div>
                </div>
            </div>

            <!-- Categories Table -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold">{{ __('Daftar Kategori') }}</h3>
                        <div class="flex gap-2">
                            <a href="{{ route('categories.create') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">
                                {{ __('+ Tambah Kategori') }}
                            </a>
                            <a href="{{ route('categories.index') }}" class="text-blue-600 hover:text-blue-900 text-sm font-medium">
                                {{ __('Lihat Semua') }} →
                            </a>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="border-b dark:border-gray-700">
                                <tr>
                                    <th class="text-left py-3 px-4 font-semibold">{{ __('Nama') }}</th>
                                    <th class="text-left py-3 px-4 font-semibold">{{ __('Slug') }}</th>
                                    <th class="text-left py-3 px-4 font-semibold">{{ __('Status') }}</th>
                                    <th class="text-left py-3 px-4 font-semibold">{{ __('Urutan') }}</th>
                                    <th class="text-left py-3 px-4 font-semibold">{{ __('Aksi') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($categories as $category)
                                    <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="py-3 px-4 font-medium">{{ $category->name }}</td>
                                        <td class="py-3 px-4">{{ $category->slug }}</td>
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
                                        <td colspan="5" class="py-4 px-4 text-center text-gray-500 dark:text-gray-400">
                                            {{ __('Tidak ada data kategori') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-semibold mb-4">{{ __('Transaksi Terbaru') }}</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="border-b dark:border-gray-700">
                                <tr>
                                    <th class="text-left py-3 px-4 font-semibold">{{ __('No. Transaksi') }}</th>
                                    <th class="text-left py-3 px-4 font-semibold">{{ __('Pelanggan') }}</th>
                                    <th class="text-left py-3 px-4 font-semibold">{{ __('Kasir') }}</th>
                                    <th class="text-left py-3 px-4 font-semibold">{{ __('Total') }}</th>
                                    <th class="text-left py-3 px-4 font-semibold">{{ __('Status') }}</th>
                                    <th class="text-left py-3 px-4 font-semibold">{{ __('Waktu') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentTransactions as $transaction)
                                    <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="py-3 px-4 font-medium">{{ $transaction->transaction_number }}</td>
                                        <td class="py-3 px-4">{{ $transaction->customer->name ?? 'Walk-in' }}</td>
                                        <td class="py-3 px-4">{{ $transaction->user->name }}</td>
                                        <td class="py-3 px-4 font-semibold">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                                        <td class="py-3 px-4">
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full
                                                {{ $transaction->status === 'completed' ? 'bg-green-100 text-green-800' : 
                                                   ($transaction->status === 'refunded' ? 'bg-red-100 text-red-800' :
                                                    'bg-yellow-100 text-yellow-800') }}">
                                                {{ ucfirst($transaction->status) }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-4">{{ $transaction->created_at->diffForHumans() }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-4 px-4 text-center text-gray-500 dark:text-gray-400">
                                            {{ __('Tidak ada data transaksi') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>