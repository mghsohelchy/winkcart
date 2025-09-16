<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'      => $this->faker->unique()->word(),
            'slug'      => $this->faker->unique()->slug(),
            'image_url' => 'https://picsum.photos/seed/' . $this->faker->uuid . '/300/300',
        ];
    }
}
