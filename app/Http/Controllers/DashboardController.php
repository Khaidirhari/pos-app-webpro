<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Redirect berdasarkan role
        return match($user->role) {
            'admin' => app(AdminDashboardController::class)->index(),
            'cashier' => app(CashierDashboardController::class)->index(),
            'staff' => app(StaffDashboardController::class)->index(),
            default => app(StaffDashboardController::class)->index(),
        };
    }
}
