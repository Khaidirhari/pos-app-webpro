<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Category CRUD routes
    Route::resource('categories', CategoryController::class);

    // Product CRUD routes
    Route::resource('products', ProductController::class);

    // Customer CRUD routes
    Route::resource('customers', CustomerController::class);

    // Transaction CRUD routes
    Route::resource('transactions', TransactionController::class);
    Route::get('transactions-pending', [TransactionController::class, 'pending'])->name('transactions.pending');
});

require __DIR__.'/auth.php';
