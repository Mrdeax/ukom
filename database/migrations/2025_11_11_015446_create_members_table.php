<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('member_number')->unique();  // Nomor member unik
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->decimal('total_purchases', 14, 2)->default(0); // Total pembelian
            $table->foreignId('created_by')->constrained('users'); // Kasir yang mendaftar
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('member_number');
            $table->index('email');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};