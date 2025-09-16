<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $electronics = Category::where('slug','electronics')->first();
        $fashion     = Category::where('slug','fashion')->first();
        $home        = Category::where('slug','home-kitchen')->first();

        $products = [
            [
                'name' => 'Wireless Headphones',
                'category_id' => $electronics?->id,
                'price' => 2500,
                'old_price' => 3200,
                'brand' => 'SoundMax',
                'stock' => 15,
                'image_url' => 'https://picsum.photos/seed/headphones/400/400',
                'short_description' => 'Noise-cancelling over-ear wireless headphones.',
                'description' => 'High-quality sound with long battery life, Bluetooth 5.0, foldable design.',
                'status' => 'active',
            ],
            [
                'name' => 'Smart Watch',
                'category_id' => $electronics?->id,
                'price' => 4500,
                'old_price' => 5000,
                'brand' => 'TechTime',
                'stock' => 20,
                'image_url' => 'https://picsum.photos/seed/smartwatch/400/400',
                'short_description' => 'Waterproof smartwatch with fitness tracking.',
                'description' => 'Tracks heart rate, sleep, and workouts. Syncs with iOS and Android.',
                'status' => 'active',
            ],
            [
                'name' => 'Casual Men’s T-Shirt',
                'category_id' => $fashion?->id,
                'price' => 800,
                'old_price' => 1200,
                'brand' => 'StyleWear',
                'stock' => 50,
                'image_url' => 'https://picsum.photos/seed/tshirt/400/400',
                'short_description' => 'Comfortable cotton t-shirt in multiple colors.',
                'description' => 'Made with 100% organic cotton, soft and breathable.',
                'status' => 'active',
            ],
            [
                'name' => 'Blender Machine',
                'category_id' => $home?->id,
                'price' => 3200,
                'old_price' => 4000,
                'brand' => 'KitchenPro',
                'stock' => 10,
                'image_url' => 'https://picsum.photos/seed/blender/400/400',
                'short_description' => 'Powerful blender for smoothies and shakes.',
                'description' => '600W motor, 3-speed settings, stainless steel blades.',
                'status' => 'active',
            ],
        ];

        foreach ($products as $p) {
            Product::updateOrCreate(['name' => $p['name']], $p);
        }
    }
}
