<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\TradeIn;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'PlayStation 5 Slim',
                'sku' => 'CON-PS5-001',
                'category' => 'Console',
                'platform' => 'PlayStation 5',
                'condition' => 'New',
                'price' => 579.99,
                'quantity' => 12,
                'minimum_stock' => 5,
                'is_preowned' => false,
            ],
            [
                'name' => 'The Last of Us Part II',
                'sku' => 'GAM-PS5-001',
                'category' => 'Video Game',
                'platform' => 'PlayStation 5',
                'condition' => 'Good',
                'price' => 39.99,
                'quantity' => 3,
                'minimum_stock' => 5,
                'is_preowned' => true,
            ],
            [
                'name' => 'Xbox Wireless Controller',
                'sku' => 'ACC-XBX-001',
                'category' => 'Accessory',
                'platform' => 'Xbox',
                'condition' => 'New',
                'price' => 74.99,
                'quantity' => 18,
                'minimum_stock' => 5,
                'is_preowned' => false,
            ],
            [
                'name' => 'Nintendo Switch OLED',
                'sku' => 'CON-NSW-001',
                'category' => 'Console',
                'platform' => 'Nintendo Switch',
                'condition' => 'Like New',
                'price' => 299.99,
                'quantity' => 4,
                'minimum_stock' => 5,
                'is_preowned' => true,
            ],
            [
                'name' => 'Spider-Man 2',
                'sku' => 'GAM-PS5-002',
                'category' => 'Video Game',
                'platform' => 'PlayStation 5',
                'condition' => 'New',
                'price' => 89.99,
                'quantity' => 15,
                'minimum_stock' => 5,
                'is_preowned' => false,
            ],
            [
                'name' => 'DualSense Wireless Controller',
                'sku' => 'ACC-PS5-001',
                'category' => 'Accessory',
                'platform' => 'PlayStation 5',
                'condition' => 'Good',
                'price' => 54.99,
                'quantity' => 2,
                'minimum_stock' => 5,
                'is_preowned' => true,
            ],
            [
                'name' => 'Sonic the Hedgehog Collectible',
                'sku' => 'COL-SON-001',
                'category' => 'Collectible',
                'platform' => 'Collectibles',
                'condition' => 'New',
                'price' => 24.99,
                'quantity' => 9,
                'minimum_stock' => 3,
                'is_preowned' => false,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['sku' => $product['sku']],
                $product
            );
        }

        $lastOfUs = Product::where('sku', 'GAM-PS5-001')->first();
        $switch = Product::where('sku', 'CON-NSW-001')->first();

        TradeIn::firstOrCreate(
            [
                'product_id' => $lastOfUs->id,
                'notes' => 'Sample pre-owned game trade-in',
            ],
            [
                'quantity' => 1,
                'condition' => 'Good',
                'credit_amount' => 18.00,
            ]
        );

        TradeIn::firstOrCreate(
            [
                'product_id' => $switch->id,
                'notes' => 'Sample console trade-in',
            ],
            [
                'quantity' => 1,
                'condition' => 'Like New',
                'credit_amount' => 180.00,
            ]
        );
    }
}
