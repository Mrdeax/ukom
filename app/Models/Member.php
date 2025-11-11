<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_number',
        'name',
        'email',
        'phone',
        'address',
        'total_purchases',
        'created_by',
        'is_active',
    ];

    protected $casts = [
        'total_purchases' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function applicableDiscountTier()
    {
        return DiscountTier::where('is_active', true)
            ->where('min_purchase', '<=', $this->total_purchases)
            ->orderBy('min_purchase', 'desc')
            ->first();
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Helpers
    public function getDiscountPercentage()
    {
        $tier = $this->applicableDiscountTier();
        return $tier ? $tier->discount_percentage : 0;
    }
}