<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products');
            $table->integer('quantity_before');        // Stok sebelum
            $table->integer('quantity_after');         // Stok sesudah
            $table->integer('quantity_change');        // Perubahan (+/-)
            $table->string('type');                    // 'sale', 'purchase', 'adjustment'
            $table->foreignId('transaction_id')->nullable()->constrained('transactions');
            $table->foreignId('user_id')->constrained('users'); // User yang ubah stok
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index('product_id');
            $table->index('type');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_history');
    }
};