@extends('layouts.app')

@section('header', 'Edit Barang')

@section('content')
    <div class="max-w-2xl">
        <div class="card">
            <form action="{{ route('products.update', $product) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="code" class="block text-sm font-medium text-primary mb-2">Kode Barang</label>
                    <input type="text" id="code" name="code" class="form-control" required value="{{ $product->code }}">
                </div>

                <div>
                    <label for="name" class="block text-sm font-medium text-primary mb-2">Nama Barang</label>
                    <input type="text" id="name" name="name" class="form-control" required value="{{ $product->name }}">
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-primary mb-2">Deskripsi</label>
                    <textarea id="description" name="description" rows="3" class="form-control">{{ $product->description }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="purchase_price" class="block text-sm font-medium text-primary mb-2">Harga Beli</label>
                        <input type="number" id="purchase_price" name="purchase_price" class="form-control" step="0.01" required value="{{ $product->purchase_price }}">
                    </div>
                    <div>
                        <label for="selling_price" class="block text-sm font-medium text-primary mb-2">Harga Jual</label>
                        <input type="number" id="selling_price" name="selling_price" class="form-control" step="0.01" required value="{{ $product->selling_price }}">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label for="stock" class="block text-sm font-medium text-primary mb-2">Stok</label>
                        <input type="number" id="stock" name="stock" class="form-control" required value="{{ $product->stock }}">
                    </div>
                    <div>
                        <label for="min_stock" class="block text-sm font-medium text-primary mb-2">Min. Stok</label>
                        <input type="number" id="min_stock" name="min_stock" class="form-control" required value="{{ $product->min_stock }}">
                    </div>
                    <div>
                        <label for="unit" class="block text-sm font-medium text-primary mb-2">Satuan</label>
                        <input type="text" id="unit" name="unit" class="form-control" value="{{ $product->unit }}">
                    </div>
                </div>

                <div class="flex gap-4">
                    <button type="submit" class="btn-primary flex-1">Simpan Perubahan</button>
                    <a href="{{ route('products.index') }}" class="btn-light flex-1 text-center">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection