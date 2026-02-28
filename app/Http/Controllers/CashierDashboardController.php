<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CashierDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Statistics untuk Cashier - fokus ke transaksi
        $todayTransactions = Transaction::whereDate('created_at', today())->count();
        $todayRevenue = Transaction::whereDate('created_at', today())
            ->where('status', 'completed')
            ->sum('total');
        $thisMonthRevenue = Transaction::whereMonth('created_at', now()->month)
            ->where('status', 'completed')
            ->sum('total');
        $myTransactions = Transaction::where('user_id', $user->id)->count();

        // Recent transactions for this cashier
        $recentTransactions = Transaction::where('user_id', $user->id)
            ->with('customer')
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();

        // Low stock products
        $lowStockProducts = Product::whereRaw('stock <= reorder_level')
            ->limit(5)
            ->get();

        return view('dashboards.cashier-dashboard', compact(
            'todayTransactions',
            'todayRevenue',
            'thisMonthRevenue',
            'myTransactions',
            'recentTransactions',
            'lowStockProducts'
        ));
    }
}
