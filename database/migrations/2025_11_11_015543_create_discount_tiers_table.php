<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('discount_tiers', function (Blueprint $table) {
            $table->id();
            $table->string('name');                              // Nama tier (Silver, Gold, Platinum)
            $table->decimal('min_purchase', 12, 2);              // Minimum pembelian untuk tier ini
            $table->decimal('discount_percentage', 5, 2);        // Diskon dalam persen (0-100)
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('is_active');
            $table->unique(['name', 'min_purchase']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('discount_tiers');
    }
};