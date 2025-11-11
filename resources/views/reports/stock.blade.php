@extends('layouts.app')

@section('header', 'Laporan Stok Barang')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <div class="flex-1 mr-4">
            <input type="text" placeholder="Cari barang..." class="form-control w-full">
        </div>
        <div class="flex gap-2">
            <span class="px-3 py-2 bg-red-100 text-red-700 rounded text-sm font-semibold">
                Stok Rendah: {{ $lowStockCount }}
            </span>
            <a href="{{ route('reports.stock.export') }}" class="btn-secondary">📥 Export Excel</a>
        </div>
    </div>

    <div class="card">
        <table class="w-full text-sm">
            <thead class="border-b border-border">
                <tr>
                    <th class="text-left py-3 px-4 font-semibold text-primary">Kode</th>
                    <th class="text-left py-3 px-4 font-semibold text-primary">Nama Barang</th>
                    <th class="text-center py-3 px-4 font-semibold text-primary">Satuan</th>
                    <th class="text-center py-3 px-4 font-semibold text-primary">Stok Saat Ini</th>
                    <th class="text-center py-3 px-4 font-semibold text-primary">Minimum</th>
                    <th class="text-center py-3 px-4 font-semibold text-primary">Status</th>
                    <th class="text-right py-3 px-4 font-semibold text-primary">Harga Jual</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr class="border-b border-border hover:bg-gray-50">
                        <td class="py-3 px-4 font-mono text-xs font-semibold">{{ $product->code }}</td>
                        <td class="py-3 px-4">{{ $product->name }}</td>
                        <td class="py-3 px-4 text-center">{{ $product->unit }}</td>
                        <td class="py-3 px-4 text-center font-semibold">{{ $product->stock }}</td>
                        <td class="py-3 px-4 text-center">{{ $product->min_stock }}</td>
                        <td class="py-3 px-4 text-center">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $product->isLowStock() ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                {{ $product->isLowStock() ? 'RENDAH' : 'NORMAL' }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-6 px-4 text-center text-secondary">Belum ada data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $products->links() }}
    </div>
@endsection