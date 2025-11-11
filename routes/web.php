<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\DiscountTierController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ReportController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Products (Admin only)
    Route::middleware('admin')->group(function () {
        Route::resource('products', ProductController::class);
    });

    // Members (Both Admin & Kasir)
    Route::resource('members', MemberController::class);

    // Discount Tiers (Admin only)
    Route::middleware('admin')->group(function () {
        Route::resource('discount-tiers', DiscountTierController::class);
    });

    // Transactions (Both Admin & Kasir)
    Route::resource('transactions', TransactionController::class)->only(['index', 'create', 'store', 'show']);
    Route::get('/transactions/{transaction}/invoice', [TransactionController::class, 'invoice'])->name('transactions.invoice');

    // Reports (Both Admin & Kasir)
    Route::get('/reports/stock', [ReportController::class, 'stockReport'])->name('reports.stock');
    Route::get('/reports/transactions', [ReportController::class, 'transactionReport'])->name('reports.transactions');
    Route::get('/reports/members', [ReportController::class, 'memberReport'])->name('reports.members');
    
    // Excel exports
    Route::get('/reports/stock/export', [ReportController::class, 'exportStock'])->name('reports.stock.export');
    Route::get('/reports/transactions/export', [ReportController::class, 'exportTransactions'])->name('reports.transactions.export');
    Route::get('/reports/members/export', [ReportController::class, 'exportMembers'])->name('reports.members.export');
});