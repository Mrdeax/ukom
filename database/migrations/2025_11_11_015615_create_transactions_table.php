<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_number')->unique();  // Nomor transaksi unik
            $table->foreignId('cashier_id')->constrained('users'); // Kasir yang transaksi
            $table->foreignId('member_id')->nullable()->constrained('members'); // Member (opsional)
            $table->decimal('subtotal', 14, 2);               // Total sebelum diskon
            $table->decimal('discount_amount', 12, 2)->default(0); // Nominal diskon
            $table->decimal('total', 14, 2);                  // Total akhir
            $table->string('payment_method')->default('cash'); // cash, card, etc
            $table->string('status')->default('completed');    // completed, cancelled
            $table->timestamp('transaction_date');
            $table->timestamps();
            
            $table->index('transaction_number');
            $table->index('cashier_id');
            $table->index('member_id');
            $table->index('transaction_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};