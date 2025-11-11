<?php

namespace Database\Seeders;

use App\Models\DiscountTier;
use Illuminate\Database\Seeder;

class DiscountTierSeeder extends Seeder
{
    public function run(): void
    {
        $tiers = [
            [
                'name' => 'Silver',
                'min_purchase' => 500000,
                'discount_percentage' => 5,
                'description' => 'Member tier Silver dengan diskon 5%',
            ],
            [
                'name' => 'Gold',
                'min_purchase' => 1000000,
                'discount_percentage' => 10,
                'description' => 'Member tier Gold dengan diskon 10%',
            ],
            [
                'name' => 'Platinum',
                'min_purchase' => 2000000,
                'discount_percentage' => 15,
                'description' => 'Member tier Platinum dengan diskon 15%',
            ],
        ];

        foreach ($tiers as $tier) {
            DiscountTier::create($tier);
        }
    }
}