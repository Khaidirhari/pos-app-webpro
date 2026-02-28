<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Transaction;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Statistics untuk Admin
        $totalUsers = User::count();
        $totalCategories = Category::count();
        $totalProducts = Product::count();
        $totalCustomers = Customer::count();
        $totalTransactions = Transaction::count();
        $totalRevenue = Transaction::where('status', 'completed')->sum('total');
        $pendingTransactions = Transaction::where('status', 'draft')->count();

        // Get data for charts
        $categories = Category::orderBy('sort_order')->limit(5)->get();
        $recentTransactions = Transaction::with('user', 'customer')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        $topCustomers = Customer::orderBy('outstanding_balance', 'desc')->limit(5)->get();

        return view('dashboards.admin-dashboard', compact(
            'totalUsers',
            'totalCategories',
            'totalProducts',
            'totalCustomers',
            'totalTransactions',
            'totalRevenue',
            'pendingTransactions',
            'categories',
            'recentTransactions',
            'topCustomers'
        ));
    }
}
