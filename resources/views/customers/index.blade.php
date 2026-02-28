<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                👥 {{ __('Manajemen Pelanggan') }}
            </h2>
            <a href="{{ route('customers.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition font-semibold">
                ➕ Tambah Pelanggan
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

                    <!-- Customers Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-100 dark:bg-gray-700">
                                <tr>
                                    <th class="text-left px-6 py-4 font-semibold">No</th>
                                    <th class="text-left px-6 py-4 font-semibold">Nama</th>
                                    <th class="text-left px-6 py-4 font-semibold">Email</th>
                                    <th class="text-left px-6 py-4 font-semibold">Telepon</th>
                                    <th class="text-left px-6 py-4 font-semibold">Kota</th>
                                    <th class="text-left px-6 py-4 font-semibold">Tipe</th>
                                    <th class="text-left px-6 py-4 font-semibold">Status</th>
                                    <th class="text-left px-6 py-4 font-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($customers as $customer)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 border-b dark:border-gray-700">
                                        <td class="px-6 py-4">{{ $loop->iteration }}</td>
                                        <td class="px-6 py-4 font-semibold">{{ $customer->name }}</td>
                                        <td class="px-6 py-4">{{ $customer->email }}</td>
                                        <td class="px-6 py-4">{{ $customer->phone }}</td>
                                        <td class="px-6 py-4">{{ $customer->city }}</td>
                                        <td class="px-6 py-4">
                                            <span class="px-3 py-1 rounded text-xs font-semibold
                                                {{ $customer->customer_type === 'retail' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200' : 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200' }}">
                                                {{ ucfirst($customer->customer_type) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            @if($customer->is_active)
                                                <span class="px-3 py-1 bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200 rounded text-xs font-semibold">
                                                    ✓ Aktif
                                                </span>
                                            @else
                                                <span class="px-3 py-1 bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200 rounded text-xs font-semibold">
                                                    ✗ Nonaktif
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 space-x-2">
                                            <a href="{{ route('customers.show', $customer->id) }}" class="text-blue-600 hover:text-blue-800 font-semibold text-sm">
                                                Lihat
                                            </a>
                                            <a href="{{ route('customers.edit', $customer->id) }}" class="text-yellow-600 hover:text-yellow-800 font-semibold text-sm">
                                                Edit
                                            </a>
                                            <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800 font-semibold text-sm" onclick="return confirm('Yakin hapus pelanggan ini?')">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                            Tidak ada data pelanggan
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-6">
                        {{ $customers->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
