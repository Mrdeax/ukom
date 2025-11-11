@extends('layouts.app')

@section('header', 'Tambah Barang Baru')

@section('content')
    <div class="max-w-2xl">
        <div class="card">
            <form action="{{ route('products.store') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label for="code" class="block text-sm font-medium text-primary mb-2">Kode Barang</label>
                    <input type="text" id="code" name="code" class="form-control" required value="{{ old('code') }}">
                </div>

                <div>
                    <label for="name" class="block text-sm font-medium text-primary mb-2">Nama Barang</label>
                    <input type="text" id="name" name="name" class="form-control" required value="{{ old('name') }}">
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-primary mb-2">Deskripsi (Opsional)</label>
                    <textarea id="description" name="description" rows="3" class="form-control">{{ old('description') }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="purchase_price" class="block text-sm font-medium text-primary mb-2">Harga Beli</label>
                        <input type="number" id="purchase_price" name="purchase_price" class="form-control" step="0.01" required value="{{ old('purchase_price') }}">
                    </div>
                    <div>
                        <label for="selling_price" class="block text-sm font-medium text-primary mb-2">Harga Jual</label>
                        <input type="number" id="selling_price" name="selling_price" class="form-control" step="0.01" required value="{{ old('selling_price') }}">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label for="stock" class="block text-sm font-medium text-primary mb-2">Stok</label>
                        <input type="number" id="stock" name="stock" class="form-control" required value="{{ old('stock', 0) }}">
                    </div>
                    <div>
                        <label for="min_stock" class="block text-sm font-medium text-primary mb-2">Min. Stok</label>
                        <input type="number" id="min_stock" name="min_stock" class="form-control" required value="{{ old('min_stock', 5) }}">
                    </div>
                    <div>
                        <label for="unit" class="block text-sm font-medium text-primary mb-2">Satuan</label>
                        <input type="text" id="unit" name="unit" class="form-control" value="{{ old('unit', 'pcs') }}">
                    </div>
                </div>

                <div class="flex gap-4">
                    <button type="submit" class="btn-primary flex-1">Simpan Barang</button>
                    <a href="{{ route('products.index') }}" class="btn-light flex-1 text-center">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection