<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Electronics', 'slug' => 'electronics', 'image_url' => 'https://picsum.photos/seed/electronics/300/300'],
            ['name' => 'Fashion',     'slug' => 'fashion',     'image_url' => 'https://picsum.photos/seed/fashion/300/300'],
            ['name' => 'Home & Kitchen', 'slug' => 'home-kitchen', 'image_url' => 'https://picsum.photos/seed/home/300/300'],
            ['name' => 'Sports',      'slug' => 'sports',      'image_url' => 'https://picsum.photos/seed/sports/300/300'],
            ['name' => 'Books',       'slug' => 'books',       'image_url' => 'https://picsum.photos/seed/books/300/300'],
            ['name' => 'Toys',        'slug' => 'toys',        'image_url' => 'https://picsum.photos/seed/toys/300/300'],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
