<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();        // Kode barang unik
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('purchase_price', 12, 2); // Harga beli
            $table->decimal('selling_price', 12, 2);  // Harga jual
            $table->integer('stock')->default(0);     // Stok barang
            $table->integer('min_stock')->default(5);  // Minimum stok
            $table->string('unit')->default('pcs');   // Satuan (pcs, box, kg, dll)
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('code');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};