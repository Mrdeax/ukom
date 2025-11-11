<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'description',
        'purchase_price',
        'selling_price',
        'stock',
        'min_stock',
        'unit',
        'is_active',
    ];

    protected $casts = [
        'purchase_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function transactionDetails()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function stockHistories()
    {
        return $this->hasMany(StockHistory::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeLowStock($query)
    {
        return $query->whereColumn('stock', '<=', 'min_stock');
    }

    // Helpers
    public function getMarginAttribute()
    {
        return $this->selling_price - $this->purchase_price;
    }

    public function getMarginPercentageAttribute()
    {
        if ($this->purchase_price == 0) return 0;
        return ($this->getMarginAttribute() / $this->purchase_price) * 100;
    }

    public function isLowStock()
    {
        return $this->stock <= $this->min_stock;
    }
}