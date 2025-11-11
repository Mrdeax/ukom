<?php

namespace App\Http\Controllers;

use App\Models\DiscountTier;
use Illuminate\Http\Request;

class DiscountTierController extends Controller
{
    public function index()
    {
        $this->authorize('admin');
        
        $tiers = DiscountTier::orderByMinPurchase()->paginate(15);
        return view('discount-tiers.index', ['tiers' => $tiers]);
    }

    public function create()
    {
        $this->authorize('admin');
        return view('discount-tiers.form');
    }

    public function store(Request $request)
    {
        $this->authorize('admin');
        
        $validated = $request->validate([
            'name' => 'required|string|unique:discount_tiers',
            'min_purchase' => 'required|numeric|min:0',
            'discount_percentage' => 'required|numeric|min:0|max:100',
            'description' => 'nullable|string',
        ]);

        DiscountTier::create($validated);
        return redirect()->route('discount-tiers.index')->with('success', 'Tier diskon berhasil ditambahkan');
    }

    public function edit(DiscountTier $discountTier)
    {
        $this->authorize('admin');
        return view('discount-tiers.form', ['tier' => $discountTier]);
    }

    public function update(Request $request, DiscountTier $discountTier)
    {
        $this->authorize('admin');
        
        $validated = $request->validate([
            'name' => 'required|string|unique:discount_tiers,name,' . $discountTier->id,
            'min_purchase' => 'required|numeric|min:0',
            'discount_percentage' => 'required|numeric|min:0|max:100',
            'description' => 'nullable|string',
        ]);

        $discountTier->update($validated);
        return redirect()->route('discount-tiers.index')->with('success', 'Tier diskon berhasil diperbarui');
    }

    public function destroy(DiscountTier $discountTier)
    {
        $this->authorize('admin');
        
        $discountTier->update(['is_active' => false]);
        return redirect()->route('discount-tiers.index')->with('success', 'Tier diskon berhasil dihapus');
    }
}