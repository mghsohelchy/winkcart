<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id'        => User::inRandomOrder()->first()?->id,
            'name'           => $this->faker->name,
            'email'          => $this->faker->safeEmail,
            'phone'          => $this->faker->phoneNumber,
            'address'        => $this->faker->address,
            'total'          => $this->faker->numberBetween(500, 10000),
            'status'         => $this->faker->randomElement(['pending','processing','shipped','delivered','cancelled']),
            'payment_method' => $this->faker->randomElement(['cod','card']),
        ];
    }
}
