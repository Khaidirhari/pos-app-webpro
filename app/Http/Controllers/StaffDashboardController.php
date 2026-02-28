<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class StaffDashboardController extends Controller
{
    public function index()
    {
        // Statistics untuk Staff - view only
        $totalCategories = Category::count();
        $totalProducts = Product::count();
        $lowStockProducts = Product::whereRaw('stock <= reorder_level')->get();
        $activeProducts = Product::where('is_active', true)->count();

        // Product listing
        $products = Product::with('category')
            ->where('is_active', true)
            ->limit(10)
            ->get();

        return view('dashboards.staff-dashboard', compact(
            'totalCategories',
            'totalProducts',
            'lowStockProducts',
            'activeProducts',
            'products'
        ));
    }
}
