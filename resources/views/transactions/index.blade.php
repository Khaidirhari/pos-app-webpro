<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                📋 {{ __('Manajemen Transaksi') }}
            </h2>
            <a href="{{ route('transactions.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition font-semibold">
                ➕ Transaksi Baru
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <!-- Success Message -->
                    @if(session('success'))
                        <div class="mb-4 p-4 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded-lg">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Transactions Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-100 dark:bg-gray-700">
                                <tr>
                                    <th class="text-left px-6 py-4 font-semibold">No</th>
                                    <th class="text-left px-6 py-4 font-semibold">No Transaksi</th>
                                    <th class="text-left px-6 py-4 font-semibold">Pelanggan</th>
                                    <th class="text-left px-6 py-4 font-semibold">Kasir</th>
                                    <th class="text-left px-6 py-4 font-semibold">Total</th>
                                    <th class="text-left px-6 py-4 font-semibold">Pembayaran</th>
                                    <th class="text-left px-6 py-4 font-semibold">Status</th>
                                    <th class="text-left px-6 py-4 font-semibold">Tanggal</th>
                                    <th class="text-left px-6 py-4 font-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($transactions as $transaction)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 border-b dark:border-gray-700">
                                        <td class="px-6 py-4">{{ $loop->iteration }}</td>
                                        <td class="px-6 py-4 font-semibold text-blue-600">{{ $transaction->transaction_number }}</td>
                                        <td class="px-6 py-4">{{ $transaction->customer->name ?? 'Walk-in' }}</td>
                                        <td class="px-6 py-4">{{ $transaction->user->name }}</td>
                                        <td class="px-6 py-4 font-semibold">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                                        <td class="px-6 py-4">
                                            <span class="px-3 py-1 rounded text-xs font-semibold
                                                {{ $transaction->payment_method === 'cash' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200' }}">
                                                {{ ucfirst($transaction->payment_method) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            @if($transaction->status === 'completed')
                                                <span class="px-3 py-1 bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200 rounded text-xs font-semibold">
                                                    ✓ Selesai
                                                </span>
                                            @else
                                                <span class="px-3 py-1 bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200 rounded text-xs font-semibold">
                                                    ⏳ Draft
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-sm">{{ $transaction->created_at->format('d M Y H:i') }}</td>
                                        <td class="px-6 py-4 space-x-2">
                                            <a href="{{ route('transactions.show', $transaction->id) }}" class="text-blue-600 hover:text-blue-800 font-semibold text-sm">
                                                Lihat
                                            </a>
                                            <a href="{{ route('transactions.edit', $transaction->id) }}" class="text-yellow-600 hover:text-yellow-800 font-semibold text-sm">
                                                Edit
                                            </a>
                                            <form action="{{ route('transactions.destroy', $transaction->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800 font-semibold text-sm" onclick="return confirm('Yakin hapus transaksi ini?')">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                            Tidak ada data transaksi
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-6">
                        {{ $transactions->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
