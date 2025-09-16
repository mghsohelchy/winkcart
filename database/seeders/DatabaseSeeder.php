<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    // public function run(): void
    // {
    //     // Default admin user
    //     \App\Models\User::firstOrCreate(
    //         ['email' => 'admin@example.com'],
    //         [
    //             'name'     => 'Admin User',
    //             'password' => bcrypt('password'),
    //             'type'     => 1, // admin
    //         ]
    //     );

    //     // Seed categories & products
    //     $this->call([
    //         CategorySeeder::class,
    //         ProductSeeder::class,
    //     ]);
    // }

public function run(): void
{
    \App\Models\User::firstOrCreate(
        ['email' => 'admin@example.com'],
        ['name' => 'Admin User', 'password' => bcrypt('password'), 'type' => 1]
    );

    $this->call([
        CategorySeeder::class,
        ProductSeeder::class,
        OrderSeeder::class,   // <— add this
    ]);
}


}
