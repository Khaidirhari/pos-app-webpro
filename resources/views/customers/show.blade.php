<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            👥 {{ __('Detail Pelanggan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Informasi Pelanggan -->
                        <div>
                            <!-- Nama -->
                            <div class="mb-6">
                                <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">Nama Pelanggan</p>
                                <h1 class="text-3xl font-bold">{{ $customer->name }}</h1>
                            </div>

                            <!-- Email & Phone -->
                            <div class="space-y-4 mb-6">
                                <div>
                                    <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">Email</p>
                                    <p class="text-lg"><a href="mailto:{{ $customer->email }}" class="text-blue-600 hover:underline">{{ $customer->email }}</a></p>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">Telepon</p>
                                    <p class="text-lg"><a href="tel:{{ $customer->phone }}" class="text-blue-600 hover:underline">{{ $customer->phone }}</a></p>
                                </div>
                            </div>

                            <!-- Alamat -->
                            <div class="mb-6">
                                <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">Alamat</p>
                                <p class="text-lg leading-relaxed">
                                    {{ $customer->address }}<br>
                                    {{ $customer->city }}, {{ $customer->province }} {{ $customer->postal_code }}
                                </p>
                            </div>

                            <!-- Tipe Pelanggan -->
                            <div class="mb-6">
                                <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">Tipe Pelanggan</p>
                                <span class="px-3 py-1 rounded text-sm font-semibold
                                    {{ $customer->customer_type === 'retail' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200' : 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200' }}">
                                    {{ ucfirst($customer->customer_type) }}
                                </span>
                            </div>

                            <!-- Status -->
                            <div class="mb-6">
                                <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">Status</p>
                                @if($customer->is_active)
                                    <span class="px-3 py-1 bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200 rounded text-sm font-semibold">
                                        ✓ Aktif
                                    </span>
                                @else
                                    <span class="px-3 py-1 bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200 rounded text-sm font-semibold">
                                        ✗ Nonaktif
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Informasi Keuangan -->
                        <div>
                            <!-- Limit Kredit -->
                            <div class="bg-blue-50 dark:bg-blue-900/20 p-6 rounded-lg mb-6">
                                <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">Limit Kredit</p>
                                <p class="text-3xl font-bold text-blue-600 dark:text-blue-400">
                                    Rp {{ number_format($customer->credit_limit, 0, ',', '.') }}
                                </p>
                            </div>

                            <!-- Outstanding Balance -->
                            <div class="bg-red-50 dark:bg-red-900/20 p-6 rounded-lg mb-6">
                                <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">Saldo Terutang</p>
                                <p class="text-3xl font-bold text-red-600 dark:text-red-400">
                                    Rp {{ number_format($customer->outstanding_balance, 0, ',', '.') }}
                                </p>
                            </div>

                            <!-- Sisa Kredit -->
                            @php
                                $remainingCredit = $customer->credit_limit - $customer->outstanding_balance;
                            @endphp
                            <div class="bg-green-50 dark:bg-green-900/20 p-6 rounded-lg mb-6">
                                <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">Sisa Kredit</p>
                                <p class="text-3xl font-bold {{ $remainingCredit >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                                    Rp {{ number_format($remainingCredit, 0, ',', '.') }}
                                </p>
                            </div>

                            <!-- Transaksi Info -->
                            <div class="bg-gray-100 dark:bg-gray-700 p-6 rounded-lg">
                                <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">Total Transaksi</p>
                                <p class="text-3xl font-bold">{{ $customer->transactions->count() }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Meta Data -->
                    <div class="mt-8 pt-6 border-t dark:border-gray-700 grid grid-cols-2 md:grid-cols-3 gap-4 text-sm">
                        <div>
                            <p class="font-semibold text-gray-500 dark:text-gray-400">Terdaftar pada</p>
                            <p>{{ $customer->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-500 dark:text-gray-400">Diperbarui</p>
                            <p>{{ $customer->updated_at->format('d M Y, H:i') }}</p>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-500 dark:text-gray-400">ID Pelanggan</p>
                            <p class="font-mono">{{ $customer->id }}</p>
                        </div>
                    </div>

                    <!-- Recent Transactions -->
                    @if($customer->transactions->count() > 0)
                        <div class="mt-8 pt-6 border-t dark:border-gray-700">
                            <h3 class="text-lg font-bold mb-4">📋 Transaksi Terbaru</h3>
                            <div class="overflow-x-auto">
                                <table class="w-full text-sm">
                                    <thead class="bg-gray-100 dark:bg-gray-700">
                                        <tr>
                                            <th class="text-left px-4 py-3 font-semibold">No Transaksi</th>
                                            <th class="text-left px-4 py-3 font-semibold">Tanggal</th>
                                            <th class="text-left px-4 py-3 font-semibold">Total</th>
                                            <th class="text-left px-4 py-3 font-semibold">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($customer->transactions->sortByDesc('created_at')->take(5) as $transaction)
                                            <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                                                <td class="px-4 py-3 font-semibold text-blue-600">{{ $transaction->transaction_number }}</td>
                                                <td class="px-4 py-3">{{ $transaction->created_at->format('d M Y H:i') }}</td>
                                                <td class="px-4 py-3 font-semibold">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                                                <td class="px-4 py-3">
                                                    <span class="px-2 py-1 rounded text-xs font-semibold
                                                        {{ $transaction->status === 'completed' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200' }}">
                                                        {{ ucfirst($transaction->status) }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    <!-- Aksi -->
                    <div class="mt-8 pt-6 border-t dark:border-gray-700 flex gap-4">
                        <a href="{{ route('customers.edit', $customer->id) }}" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold">
                            ✏️ Edit
                        </a>
                        <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-semibold" onclick="return confirm('Yakin hapus pelanggan ini?')">
                                🗑️ Hapus
                            </button>
                        </form>
                        <a href="{{ route('customers.index') }}" class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition font-semibold ml-auto">
                            ← Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
