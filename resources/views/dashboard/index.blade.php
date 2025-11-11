@extends('layouts.app')

@section('header', 'Dashboard')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Card Total Penjualan -->
        <div class="card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-secondary text-sm font-medium">Penjualan Hari Ini</p>
                    <p class="text-2xl font-bold text-primary mt-2">Rp {{ number_format($totalSalestoday, 0, ',', '.') }}</p>
                </div>
                <div class="text-4xl text-green-500">💰</div>
            </div>
        </div>

        <!-- Card Total Transaksi -->
        <div class="card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-secondary text-sm font-medium">Transaksi Hari Ini</p>
                    <p class="text-2xl font-bold text-primary mt-2">{{ $totalTransactions }}</p>
                </div>
                <div class="text-4xl text-blue-500">📊</div>
            </div>
        </div>

        <!-- Card Low Stock -->
        <div class="card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-secondary text-sm font-medium">Barang Stok Rendah</p>
                    <p class="text-2xl font-bold text-primary mt-2">{{ $lowStockProducts }}</p>
                </div>
                <div class="text-4xl text-red-500">⚠️</div>
            </div>
        </div>

        <!-- Card Total Member -->
        <div class="card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-secondary text-sm font-medium">Total Member</p>
                    <p class="text-2xl font-bold text-primary mt-2">{{ \App\Models\Member::active()->count() }}</p>
                </div>
                <div class="text-4xl text-purple-500">👥</div>
            </div>
        </div>
    </div>

    <!-- Top Products Table -->
    <div class="card">
        <h3 class="text-lg font-bold text-primary mb-4">Produk Terlaris Hari Ini</h3>
        <table class="w-full text-sm">
            <thead class="border-b border-border">
                <tr>
                    <th class="text-left py-3 px-4 font-semibold text-primary">Produk</th>
                    <th class="text-right py-3 px-4 font-semibold text-primary">Terjual</th>
                    <th class="text-right py-3 px-4 font-semibold text-primary">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($topProducts as $item)
                    <tr class="border-b border-border hover:bg-gray-50">
                        <td class="py-3 px-4">{{ $item->product->name }}</td>
                        <td class="py-3 px-4 text-right">{{ $item->total_qty }} {{ $item->product->unit }}</td>
                        <td class="py-3 px-4 text-right font-semibold">Rp {{ number_format($item->total_qty * $item->product->selling_price, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="py-4 px-4 text-center text-secondary">Belum ada transaksi hari ini</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection