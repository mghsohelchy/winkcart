<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure we have some non-admin users
        if (User::where('type', '!=', 1)->count() < 5) {
            User::factory()->count(5)->create();
        }

        $users    = User::where('type', '!=', 1)->get();
        $products = Product::query()->where('status', 'active')->get();

        if ($products->isEmpty() || $users->isEmpty()) {
            $this->command->warn('Skip OrderSeeder: need active products and non-admin users.');
            return;
        }

        // Create 10 demo orders
        for ($i = 0; $i < 10; $i++) {
            $user = $users->random();

            $order = Order::create([
                'user_id'        => $user->id,
                'name'           => $user->name,
                'email'          => $user->email,
                'phone'          => '017' . rand(10000000, 99999999),
                'address'        => 'Demo Address, City',
                'total'          => 0, // will recalc below
                'status'         => collect(['pending','processing','shipped','delivered'])->random(),
                'payment_method' => collect(['cod','card'])->random(),
            ]);

            // Choose safely: shuffle + take avoids random($n) exceptions
            $maxItems   = min(5, $products->count());
            $itemsCount = max(1, rand(2, $maxItems));
            $chosen     = $products->shuffle()->take($itemsCount);

            $sum = 0;
            foreach ($chosen as $p) {
                $qty   = rand(1, 3);
                $price = (int) $p->price;
                $sub   = $price * $qty;

                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $p->id,
                    'price'      => $price,
                    'qty'        => $qty,
                    'subtotal'   => $sub,
                ]);

                $sum += $sub;
            }

            $order->update(['total' => $sum]);
        }
    }
}
