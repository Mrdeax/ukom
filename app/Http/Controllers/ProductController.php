<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $this->authorize('admin');
        
        $products = Product::paginate(15);
        return view('products.index', ['products' => $products]);
    }

    public function create()
    {
        $this->authorize('admin');
        return view('products.create');
    }

    public function store(Request $request)
    {
        $this->authorize('admin');
        
        $validated = $request->validate([
            'code' => 'required|unique:products',
            'name' => 'required|string',
            'description' => 'nullable|string',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'unit' => 'required|string',
        ]);

        Product::create($validated);
        return redirect()->route('products.index')->with('success', 'Barang berhasil ditambahkan');
    }

    public function edit(Product $product)
    {
        $this->authorize('admin');
        return view('products.edit', ['product' => $product]);
    }

    public function update(Request $request, Product $product)
    {
        $this->authorize('admin');
        
        $validated = $request->validate([
            'code' => 'required|unique:products,code,' . $product->id,
            'name' => 'required|string',
            'description' => 'nullable|string',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'unit' => 'required|string',
        ]);

        $product->update($validated);
        return redirect()->route('products.index')->with('success', 'Barang berhasil diperbarui');
    }

    public function destroy(Product $product)
    {
        $this->authorize('admin');
        
        $product->update(['is_active' => false]);
        return redirect()->route('products.index')->with('success', 'Barang berhasil dihapus');
    }
}