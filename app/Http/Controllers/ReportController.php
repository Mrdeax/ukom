<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\Member;
use App\Exports\StockReportExport;
use App\Exports\TransactionReportExport;
use App\Exports\MemberReportExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function stockReport(Request $request)
    {
        $query = Product::active();
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
        }

        $products = $query->paginate(15);
        
        return view('reports.stock', [
            'products' => $products,
            'lowStockCount' => Product::lowStock()->active()->count(),
        ]);
    }

    public function transactionReport(Request $request)
    {
        $query = Transaction::with(['cashier', 'member'])->completed();

        if ($request->filled('start_date')) {
            $query->where('transaction_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->where('transaction_date', '<=', $request->end_date . ' 23:59:59');
        }

        if ($request->filled('cashier_id')) {
            $query->where('cashier_id', $request->cashier_id);
        }

        $transactions = $query->latest('transaction_date')->paginate(15);
        $cashiers = \App\Models\User::kasir()->get();

        return view('reports.transactions', [
            'transactions' => $transactions,
            'cashiers' => $cashiers,
            'totalRevenue' => $query->sum('total'),
        ]);
    }

    public function memberReport(Request $request)
    {
        $query = Member::active();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('member_number', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
        }

        $members = $query->latest('created_at')->paginate(15);

        return view('reports.members', ['members' => $members]);
    }

    public function exportStock()
    {
        return Excel::download(new StockReportExport, 'laporan-stok-' . date('Y-m-d') . '.xlsx');
    }

    public function exportTransactions(Request $request)
    {
        $startDate = $request->start_date ?? now()->firstOfMonth();
        $endDate = $request->end_date ?? now();

        return Excel::download(
            new TransactionReportExport($startDate, $endDate),
            'laporan-transaksi-' . date('Y-m-d') . '.xlsx'
        );
    }

    public function exportMembers()
    {
        return Excel::download(new MemberReportExport, 'laporan-member-' . date('Y-m-d') . '.xlsx');
    }
}