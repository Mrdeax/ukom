<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\StockHistory;
use App\Models\Member;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class TransactionService
{
    public function createTransaction(array $data)
    {
        return DB::transaction(function () use ($data) {
            // Create transaction
            $transaction = Transaction::create([
                'transaction_number' => $this->generateTransactionNumber(),
                'cashier_id' => $data['cashier_id'],
                'member_id' => $data['member_id'] ?? null,
                'subtotal' => $data['subtotal'],
                'discount_amount' => $data['discount_amount'] ?? 0,
                'total' => $data['total'],
                'payment_method' => $data['payment_method'] ?? 'cash',
                'status' => 'completed',
                'transaction_date' => now(),
            ]);

            // Add transaction details & reduce stock
            foreach ($data['items'] as $item) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['subtotal'],
                ]);

                // Reduce stock
                $product = Product::find($item['product_id']);
                $oldStock = $product->stock;
                $newStock = $oldStock - $item['quantity'];
                
                $product->update(['stock' => $newStock]);

                // Record stock history
                StockHistory::create([
                    'product_id' => $item['product_id'],
                    'quantity_before' => $oldStock,
                    'quantity_after' => $newStock,
                    'quantity_change' => -$item['quantity'],
                    'type' => 'sale',
                    'transaction_id' => $transaction->id,
                    'user_id' => $data['cashier_id'],
                    'notes' => 'Sale transaction',
                ]);
            }

            // Update member total purchases
            if ($data['member_id'] ?? null) {
                $member = Member::find($data['member_id']);
                $member->increment('total_purchases', $transaction->total);
            }

            return $transaction;
        });
    }

    public function calculateDiscount($memberId, $subtotal)
    {
        if (!$memberId) {
            return 0;
        }

        $member = Member::find($memberId);
        if (!$member) {
            return 0;
        }

        $discountPercentage = $member->getDiscountPercentage();
        return ($subtotal * $discountPercentage) / 100;
    }

    public function generateTransactionNumber()
    {
        $date = now()->format('Ymd');
        $count = Transaction::whereDate('created_at', now())->count() + 1;
        return 'TRX-' . $date . '-' . str_pad($count, 5, '0', STR_PAD_LEFT);
    }

    public function getMemberTier($memberId)
    {
        $member = Member::find($memberId);
        return $member->applicableDiscountTier();
    }
}