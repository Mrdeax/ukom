@extends('layouts.app')

@section('header', 'Data Barang')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <div class="flex-1 mr-4">
            <input type="text" placeholder="Cari barang..." class="form-control w-full">
        </div>
        <a href="{{ route('products.create') }}" class="btn-primary">+ Tambah Barang</a>
    </div>

    <div class="card">
        <table class="w-full text-sm">
            <thead class="border-b border-border">
                <tr>
                    <th class="text-left py-3 px-4 font-semibold text-primary">Kode</th>
                    <th class="text-left py-3 px-4 font-semibold text-primary">Nama</th>
                    <th class="text-right py-3 px-4 font-semibold text-primary">Harga Jual</th>
                    <th class="text-center py-3 px-4 font-semibold text-primary">Stok</th>
                    <th class="text-center py-3 px-4 font-semibold text-primary">Status</th>
                    <th class="text-center py-3 px-4 font-semibold text-primary">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr class="border-b border-border hover:bg-gray-50">
                        <td class="py-3 px-4 font-mono text-xs">{{ $product->code }}</td>
                        <td class="py-3 px-4">{{ $product->name }}</td>
                        <td class="py-3 px-4 text-right">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>
                        <td class="py-3 px-4 text-center">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $product->isLowStock() ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                {{ $product->stock }} {{ $product->unit }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-center">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $product->is_active ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700' }}">
                                {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-center">
                            <a href="{{ route('products.edit', $product) }}" class="text-blue-600 hover:underline text-xs font-semibold">Edit</a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline" onclick="return confirm('Hapus barang ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline text-xs font-semibold ml-2">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-6 px-4 text-center text-secondary">Belum ada data barang</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $products->links() }}
    </div>
@endsection