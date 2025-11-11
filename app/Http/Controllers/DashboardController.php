<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Product;
use App\Models\Member;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $totalSalestoday = Transaction::whereDate('transaction_date', now())
            ->completed()
            ->sum('total');
        
        $totalTransactions = Transaction::whereDate('transaction_date', now())
            ->completed()
            ->count();
        
        $lowStockProducts = Product::lowStock()->active()->count();
        
        $todayTopProducts = TransactionDetail::query()
            ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->whereDate('transactions.transaction_date', now())
            ->select('transaction_details.product_id', DB::raw('SUM(transaction_details.quantity) as total_qty'))
            ->groupBy('transaction_details.product_id')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        return view('dashboard.index', [
            'totalSalestoday' => $totalSalestoday,
            'totalTransactions' => $totalTransactions,
            'lowStockProducts' => $lowStockProducts,
            'topProducts' => $todayTopProducts,
        ]);
    }
}