<nav x-data="{ open: false }" class="bg-white dark:bg-gray-800 border-r border-gray-100 dark:border-gray-700 w-64 fixed h-full left-0 top-0">
    <!-- Sidebar Navigation -->
    <div class="flex flex-col h-full">
        <!-- Logo -->
        <div class="flex items-center justify-between px-4 py-6 border-b border-gray-100 dark:border-gray-700">
            <a href="{{ route('dashboard') }}" class="flex items-center flex-1">
                <x-application-logo class="block h-8 w-auto fill-current text-gray-800 dark:text-gray-200" />
            </a>
            <!-- Mobile Menu Toggle -->
            <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-500 hover:text-gray-500 dark:hover:bg-gray-900 focus:outline-none md:hidden">
                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <!-- Navigation Menu -->
        <div :class="{'block': open, 'hidden': ! open}" class="hidden md:block flex-1 overflow-y-auto">
            <div class="px-4 py-6 space-y-2">
                <a href="{{ route('dashboard') }}" class="block px-4 py-3 rounded-lg font-medium transition {{ request()->routeIs('dashboard') ? 'bg-blue-50 dark:bg-blue-900/50 text-blue-600 dark:text-blue-200' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                    Dashboard
                </a>
                <a href="{{ route('categories.index') }}" class="block px-4 py-3 rounded-lg font-medium transition {{ request()->routeIs('categories.*') ? 'bg-blue-50 dark:bg-blue-900/50 text-blue-600 dark:text-blue-200' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                    Kategori
                </a>
                <a href="{{ route('products.index') }}" class="block px-4 py-3 rounded-lg font-medium transition {{ request()->routeIs('products.*') ? 'bg-blue-50 dark:bg-blue-900/50 text-blue-600 dark:text-blue-200' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                    Produk
                </a>
                <a href="{{ route('customers.index') }}" class="block px-4 py-3 rounded-lg font-medium transition {{ request()->routeIs('customers.*') ? 'bg-blue-50 dark:bg-blue-900/50 text-blue-600 dark:text-blue-200' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                    Pelanggan
                </a>
                <a href="{{ route('transactions.index') }}" class="block px-4 py-3 rounded-lg font-medium transition {{ request()->routeIs('transactions.*') && !request()->routeIs('transactions.pending') ? 'bg-blue-50 dark:bg-blue-900/50 text-blue-600 dark:text-blue-200' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                    Transaksi
                </a>
                <a href="{{ route('transactions.pending') }}" class="block px-4 py-3 rounded-lg font-medium transition {{ request()->routeIs('transactions.pending') ? 'bg-blue-50 dark:bg-blue-900/50 text-blue-600 dark:text-blue-200' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                    Pending
                </a>
            </div>
        </div>

        <!-- User Menu at Bottom -->
        <div class="border-t border-gray-100 dark:border-gray-700 px-4 py-4">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <div class="font-medium text-gray-800 dark:text-gray-200">{{ Auth::user()->name }}</div>
                    <div class="text-sm text-gray-500 dark:text-gray-400">{{ Auth::user()->email }}</div>
                </div>
            </div>
            <div class="space-y-2">
                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition font-medium text-sm">
                    Profile
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button onclick="event.preventDefault(); this.closest('form').submit();" class="w-full text-left px-4 py-2 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition font-medium text-sm">
                        Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
