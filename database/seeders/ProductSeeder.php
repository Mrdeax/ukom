<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'code' => 'PRD001',
                'name' => 'Gula 1kg',
                'description' => 'Gula pasir berkualitas 1kg',
                'purchase_price' => 10000,
                'selling_price' => 13000,
                'stock' => 50,
                'min_stock' => 10,
                'unit' => 'pcs',
            ],
            [
                'code' => 'PRD002',
                'name' => 'Minyak Goreng 2L',
                'description' => 'Minyak goreng berkualitas 2L',
                'purchase_price' => 25000,
                'selling_price' => 32000,
                'stock' => 30,
                'min_stock' => 5,
                'unit' => 'botol',
            ],
            [
                'code' => 'PRD003',
                'name' => 'Beras Putih 5kg',
                'description' => 'Beras putih premium 5kg',
                'purchase_price' => 60000,
                'selling_price' => 75000,
                'stock' => 25,
                'min_stock' => 8,
                'unit' => 'pcs',
            ],
            [
                'code' => 'PRD004',
                'name' => 'Telur Ayam 10 butir',
                'description' => 'Telur ayam segar 10 butir',
                'purchase_price' => 22000,
                'selling_price' => 28000,
                'stock' => 40,
                'min_stock' => 15,
                'unit' => 'pcs',
            ],
            [
                'code' => 'PRD005',
                'name' => 'Tepung Terigu 1kg',
                'description' => 'Tepung terigu 1kg',
                'purchase_price' => 8000,
                'selling_price' => 11000,
                'stock' => 60,
                'min_stock' => 20,
                'unit' => 'pcs',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}