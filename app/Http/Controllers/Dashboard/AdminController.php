<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;

class AdminController extends Controller
{
    public function index()
    {
        try {
            $totalProducts   = Product::query()->count();
            $totalCategories = Category::query()->count();
            $totalOrders     = Order::query()->count();
        } catch (\Throwable $e) {
            $totalProducts = $totalCategories = $totalOrders = 0;
        }

        return view('dashboard.admin.index', compact('totalProducts','totalCategories','totalOrders'));
    }
}
