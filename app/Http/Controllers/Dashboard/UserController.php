<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Order;

class UserController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        try {
            $orders = Order::query()
                ->when($user, fn($q) => $q->where('user_id', $user->id))
                ->latest()->take(5)->get();

            $totalOrders = $orders->count();
            $totalSpent  = $orders->sum('total');
        } catch (\Throwable $e) {
            $orders = collect();
            $totalOrders = 0;
            $totalSpent  = 0;
        }

        $cartCount = collect(session('cart', []))->sum();

        return view('dashboard.user.index', [
            'recentOrders' => $orders,
            'totalOrders'  => $totalOrders,
            'totalSpent'   => $totalSpent,
            'cartCount'    => $cartCount,
        ]);
    }
}
