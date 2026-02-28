<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            📋 {{ __('Detail Transaksi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <!-- Header Info -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                        <!-- Left Side -->
                        <div>
                            <!-- No Transaksi -->
                            <div class="mb-4">
                                <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">No Transaksi</p>
                                <h1 class="text-2xl font-bold text-blue-600">{{ $transaction->transaction_number }}</h1>
                            </div>

                            <!-- Pelanggan -->
                            <div class="mb-4">
                                <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">Pelanggan</p>
                                <p class="text-lg font-semibold">{{ $transaction->customer->name ?? 'Walk-in' }}</p>
                            </div>

                            <!-- Kasir -->
                            <div class="mb-4">
                                <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">Kasir</p>
                                <p class="text-lg font-semibold">{{ $transaction->user->name }}</p>
                            </div>

                            <!-- Status -->
                            <div class="mb-4">
                                <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">Status</p>
                                @if($transaction->status === 'completed')
                                    <span class="px-3 py-1 bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200 rounded text-sm font-semibold">
                                        ✓ Selesai
                                    </span>
                                @else
                                    <span class="px-3 py-1 bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200 rounded text-sm font-semibold">
                                        ⏳ Draft
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Right Side -->
                        <div class="space-y-4">
                            <!-- Tanggal -->
                            <div>
                                <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">Tanggal</p>
                                <p class="text-lg">{{ $transaction->created_at->format('d M Y, H:i') }}</p>
                            </div>

                            <!-- Metode Pembayaran -->
                            <div>
                                <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">Metode Pembayaran</p>
                                <span class="px-3 py-1 rounded text-sm font-semibold
                                    {{ $transaction->payment_method === 'cash' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200' }}">
                                    {{ ucfirst($transaction->payment_method) }}
                                </span>
                            </div>

                            <!-- Catatan -->
                            @if($transaction->notes)
                                <div>
                                    <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">Catatan</p>
                                    <p class="text-lg">{{ $transaction->notes }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Financial Details -->
                    <div class="border-t dark:border-gray-700 pt-6 mb-8">
                        <h3 class="text-lg font-bold mb-4">💰 Detail Keuangan</h3>
                        
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                            <!-- Subtotal -->
                            <div class="bg-gray-100 dark:bg-gray-700 p-4 rounded-lg">
                                <p class="text-sm font-semibold text-gray-600 dark:text-gray-400">Subtotal</p>
                                <p class="text-2xl font-bold">Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</p>
                            </div>

                            <!-- Tax -->
                            <div class="bg-red-50 dark:bg-red-900/20 p-4 rounded-lg">
                                <p class="text-sm font-semibold text-red-700 dark:text-red-400">Pajak</p>
                                <p class="text-2xl font-bold text-red-600 dark:text-red-400">Rp {{ number_format($transaction->tax, 0, ',', '.') }}</p>
                            </div>

                            <!-- Discount -->
                            <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg">
                                <p class="text-sm font-semibold text-blue-700 dark:text-blue-400">Diskon</p>
                                <p class="text-2xl font-bold text-blue-600 dark:text-blue-400">-Rp {{ number_format($transaction->discount, 0, ',', '.') }}</p>
                            </div>

                            <!-- Total -->
                            <div class="bg-green-50 dark:bg-green-900/20 p-4 rounded-lg md:col-span-2">
                                <p class="text-sm font-semibold text-green-700 dark:text-green-400">Total</p>
                                <p class="text-3xl font-bold text-green-600 dark:text-green-400">Rp {{ number_format($transaction->total, 0, ',', '.') }}</p>
                            </div>

                            <!-- Change -->
                            <div class="bg-purple-50 dark:bg-purple-900/20 p-4 rounded-lg">
                                <p class="text-sm font-semibold text-purple-700 dark:text-purple-400">Kembalian</p>
                                <p class="text-2xl font-bold text-purple-600 dark:text-purple-400">Rp {{ number_format($transaction->change, 0, ',', '.') }}</p>
                            </div>
                        </div>

                        <!-- Payment Info -->
                        <div class="mt-4 p-4 bg-orange-50 dark:bg-orange-900/20 rounded-lg">
                            <p class="text-sm font-semibold text-orange-700 dark:text-orange-400 mb-2">Pembayaran</p>
                            <p class="text-2xl font-bold text-orange-600 dark:text-orange-400">Rp {{ number_format($transaction->amount_paid, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <!-- Transaction Details -->
                    @if($transaction->transactionDetails->count() > 0)
                        <div class="border-t dark:border-gray-700 pt-6 mb-8">
                            <h3 class="text-lg font-bold mb-4">📦 Item Transaksi</h3>
                            <div class="overflow-x-auto">
                                <table class="w-full text-sm">
                                    <thead class="bg-gray-100 dark:bg-gray-700">
                                        <tr>
                                            <th class="text-left px-4 py-3 font-semibold">Produk</th>
                                            <th class="text-left px-4 py-3 font-semibold">Qty</th>
                                            <th class="text-left px-4 py-3 font-semibold">Harga</th>
                                            <th class="text-left px-4 py-3 font-semibold">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($transaction->transactionDetails as $detail)
                                            <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                                                <td class="px-4 py-3 font-semibold">{{ $detail->product->name }}</td>
                                                <td class="px-4 py-3">{{ $detail->quantity }}</td>
                                                <td class="px-4 py-3">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                                                <td class="px-4 py-3 font-semibold">Rp {{ number_format($detail->line_total, 0, ',', '.') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    <!-- Meta Info -->
                    <div class="border-t dark:border-gray-700 pt-6 grid grid-cols-2 md:grid-cols-3 gap-4 text-sm mb-8">
                        <div>
                            <p class="font-semibold text-gray-500 dark:text-gray-400">Dibuat pada</p>
                            <p>{{ $transaction->created_at->format('d M Y H:i') }}</p>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-500 dark:text-gray-400">Diperbarui</p>
                            <p>{{ $transaction->updated_at->format('d M Y H:i') }}</p>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-500 dark:text-gray-400">ID Transaksi</p>
                            <p class="font-mono">{{ $transaction->id }}</p>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="border-t dark:border-gray-700 pt-6 flex gap-4">
                        <a href="{{ route('transactions.edit', $transaction->id) }}" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold">
                            ✏️ Edit
                        </a>
                        <form action="{{ route('transactions.destroy', $transaction->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-semibold" onclick="return confirm('Yakin hapus transaksi ini?')">
                                🗑️ Hapus
                            </button>
                        </form>
                        <a href="{{ route('transactions.index') }}" class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition font-semibold ml-auto">
                            ← Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
