<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Category;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id'       => Category::inRandomOrder()->first()?->id,
            'name'              => $this->faker->words(3, true),
            'price'             => $this->faker->numberBetween(200, 5000),
            'old_price'         => $this->faker->optional()->numberBetween(250, 6000),
            'stock'             => $this->faker->numberBetween(0, 100),
            'brand'             => $this->faker->company,
            'color'             => $this->faker->safeColorName(),
            'image_url'         => 'https://picsum.photos/seed/' . $this->faker->uuid . '/400/400',
            'short_description' => $this->faker->sentence(8),
            'description'       => $this->faker->paragraph(4),
            'status'            => $this->faker->randomElement(['active','draft']),
        ];
    }
}
