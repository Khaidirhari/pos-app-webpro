@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-center text-gray-900 dark:text-gray-100">
                <!-- Alert -->
                <div class="mb-6 p-4 bg-red-100 dark:bg-red-900 border-l-4 border-red-600 rounded">
                    <p class="text-red-800 dark:text-red-200 font-bold text-lg">
                        🔒 Akses Ditolak
                    </p>
                </div>

                <!-- Icon -->
                <div class="mb-6">
                    <svg class="w-24 h-24 mx-auto text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </div>

                <!-- Message -->
                <h1 class="text-3xl font-bold mb-2">403</h1>
                <p class="text-xl font-semibold mb-2">Akses Tidak Diizinkan</p>
                <p class="text-gray-600 dark:text-gray-400 mb-6 max-w-md mx-auto">
                    Staff hanya memiliki akses read-only (melihat data saja). Anda tidak dapat membuat, mengedit, atau menghapus data.
                </p>

                <!-- Permission Info -->
                <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4 mb-6 text-left max-w-md mx-auto">
                    <p class="font-semibold text-blue-900 dark:text-blue-200 mb-2">📋 Hak Akses Staff:</p>
                    <ul class="text-blue-800 dark:text-blue-300 text-sm space-y-1">
                        <li>✅ Melihat daftar kategori, produk, pelanggan, transaksi</li>
                        <li>✅ Melihat detail masing-masing data</li>
                        <li>❌ Membuat data baru</li>
                        <li>❌ Mengedit data</li>
                        <li>❌ Menghapus data</li>
                    </ul>
                </div>

                <!-- Button -->
                <div class="flex gap-4 justify-center">
                    <a href="{{ route('dashboard') }}" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold">
                        ← Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
