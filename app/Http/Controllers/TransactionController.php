<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Product;
use App\Models\Member;
use App\Services\TransactionService;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    protected $transactionService;

    public function __construct(TransactionService $transactionService)
    {
        $this->transactionService = $transactionService;
    }

    public function index()
    {
        $transactions = Transaction::with(['cashier', 'member'])
            ->latest('transaction_date')
            ->paginate(15);
        
        return view('transactions.index', ['transactions' => $transactions]);
    }

    public function create()
    {
        $products = Product::active()->get();
        $members = Member::active()->get();
        
        return view('transactions.create', [
            'products' => $products,
            'members' => $members,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'nullable|exists:members,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'payment_method' => 'required|string',
        ]);

        // Calculate subtotal
        $subtotal = 0;
        $items = [];

        foreach ($validated['items'] as $item) {
            $product = Product::find($item['product_id']);
            $quantity = $item['quantity'];
            $itemSubtotal = $product->selling_price * $quantity;
            
            $items[] = [
                'product_id' => $product->id,
                'quantity' => $quantity,
                'unit_price' => $product->selling_price,
                'subtotal' => $itemSubtotal,
            ];

            $subtotal += $itemSubtotal;
        }

        // Calculate discount
        $discountAmount = $this->transactionService->calculateDiscount(
            $validated['member_id'] ?? null,
            $subtotal
        );

        $total = $subtotal - $discountAmount;

        // Create transaction
        $transaction = $this->transactionService->createTransaction([
            'cashier_id' => auth()->id(),
            'member_id' => $validated['member_id'] ?? null,
            'subtotal' => $subtotal,
            'discount_amount' => $discountAmount,
            'total' => $total,
            'payment_method' => $validated['payment_method'],
            'items' => $items,
        ]);

        return redirect()->route('transactions.show', $transaction)->with('success', 'Transaksi berhasil dibuat');
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['cashier', 'member', 'details.product']);
        return view('transactions.show', ['transaction' => $transaction]);
    }
}