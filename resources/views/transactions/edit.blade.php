<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            ✏️ {{ __('Edit Transaksi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('transactions.update', $transaction->id) }}" method="POST" id="transactionForm">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Pelanggan -->
                            <div>
                                <label for="customer_id" class="block mb-2 font-semibold">Pelanggan (Opsional)</label>
                                <select id="customer_id" name="customer_id" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('customer_id') border-red-500 @enderror">
                                    <option value="">-- Walk-in / Tidak Ada --</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}" {{ old('customer_id', $transaction->customer_id) == $customer->id ? 'selected' : '' }}>
                                            {{ $customer->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('customer_id')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Metode Pembayaran -->
                            <div>
                                <label for="payment_method" class="block mb-2 font-semibold">Metode Pembayaran <span class="text-red-600">*</span></label>
                                <select id="payment_method" name="payment_method" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('payment_method') border-red-500 @enderror" required>
                                    <option value="">-- Pilih Metode --</option>
                                    <option value="cash" {{ old('payment_method', $transaction->payment_method) == 'cash' ? 'selected' : '' }}>Cash</option>
                                    <option value="debit" {{ old('payment_method', $transaction->payment_method) == 'debit' ? 'selected' : '' }}>Debit</option>
                                    <option value="credit" {{ old('payment_method', $transaction->payment_method) == 'credit' ? 'selected' : '' }}>Kredit</option>
                                    <option value="transfer" {{ old('payment_method', $transaction->payment_method) == 'transfer' ? 'selected' : '' }}>Transfer</option>
                                </select>
                                @error('payment_method')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Subtotal, Tax, Discount -->
                        <div class="grid grid-cols-3 gap-4 mb-6">
                            <div>
                                <label for="subtotal" class="block mb-2 font-semibold">Subtotal <span class="text-red-600">*</span></label>
                                <input type="number" id="subtotal" name="subtotal" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('subtotal') border-red-500 @enderror" value="{{ old('subtotal', $transaction->subtotal) }}" step="0.01" min="0" required>
                                @error('subtotal')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="tax" class="block mb-2 font-semibold">Pajak <span class="text-red-600">*</span></label>
                                <input type="number" id="tax" name="tax" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('tax') border-red-500 @enderror" value="{{ old('tax', $transaction->tax) }}" step="0.01" min="0" required>
                                @error('tax')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="discount" class="block mb-2 font-semibold">Diskon <span class="text-red-600">*</span></label>
                                <input type="number" id="discount" name="discount" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('discount') border-red-500 @enderror" value="{{ old('discount', $transaction->discount) }}" step="0.01" min="0" required>
                                @error('discount')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Total, Bayar, Kembalian -->
                        <div class="grid grid-cols-3 gap-4 mb-6">
                            <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg">
                                <label for="total" class="block mb-2 font-semibold text-blue-900 dark:text-blue-200">Total <span class="text-red-600">*</span></label>
                                <input type="number" id="total" name="total" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('total') border-red-500 @enderror" value="{{ old('total', $transaction->total) }}" step="0.01" min="0" required readonly>
                                @error('total')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="amount_paid" class="block mb-2 font-semibold">Bayar <span class="text-red-600">*</span></label>
                                <input type="number" id="amount_paid" name="amount_paid" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('amount_paid') border-red-500 @enderror" value="{{ old('amount_paid', $transaction->amount_paid) }}" step="0.01" min="0" required>
                                @error('amount_paid')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="bg-green-50 dark:bg-green-900/20 p-4 rounded-lg">
                                <label for="change" class="block mb-2 font-semibold text-green-900 dark:text-green-200">Kembalian <span class="text-red-600">*</span></label>
                                <input type="number" id="change" name="change" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('change') border-red-500 @enderror" value="{{ old('change', $transaction->change) }}" step="0.01" min="0" required readonly>
                                @error('change')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="mb-6">
                            <label for="status" class="block mb-2 font-semibold">Status <span class="text-red-600">*</span></label>
                            <select id="status" name="status" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('status') border-red-500 @enderror" required>
                                <option value="draft" {{ old('status', $transaction->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="completed" {{ old('status', $transaction->status) == 'completed' ? 'selected' : '' }}>Selesai</option>
                            </select>
                            @error('status')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Catatan -->
                        <div class="mb-6">
                            <label for="notes" class="block mb-2 font-semibold">Catatan</label>
                            <textarea id="notes" name="notes" class="w-full px-4 py-2 border dark:border-gray-700 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" rows="3" placeholder="Catatan tambahan (opsional)">{{ old('notes', $transaction->notes) }}</textarea>
                            @error('notes')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tombol -->
                        <div class="flex gap-4">
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold">
                                Update Transaksi
                            </button>
                            <a href="{{ route('transactions.index') }}" class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition font-semibold">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto-calculate Total and Change
        function updateCalculations() {
            const subtotal = parseFloat(document.getElementById('subtotal').value) || 0;
            const tax = parseFloat(document.getElementById('tax').value) || 0;
            const discount = parseFloat(document.getElementById('discount').value) || 0;
            const amountPaid = parseFloat(document.getElementById('amount_paid').value) || 0;
            
            const total = subtotal + tax - discount;
            const change = amountPaid - total;
            
            document.getElementById('total').value = total.toFixed(2);
            document.getElementById('change').value = change >= 0 ? change.toFixed(2) : 0;
        }

        document.getElementById('subtotal').addEventListener('change', updateCalculations);
        document.getElementById('tax').addEventListener('change', updateCalculations);
        document.getElementById('discount').addEventListener('change', updateCalculations);
        document.getElementById('amount_paid').addEventListener('change', updateCalculations);

        // Initial calculation
        updateCalculations();
    </script>
</x-app-layout>
