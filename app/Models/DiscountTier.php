<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiscountTier extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'min_purchase',
        'discount_percentage',
        'description',
        'is_active',
    ];

    protected $casts = [
        'min_purchase' => 'decimal:2',
        'discount_percentage' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrderByMinPurchase($query)
    {
        return $query->orderBy('min_purchase', 'asc');
    }
}