<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    /** Home page */
    public function index()
    {
        try {
            $products   = Product::query()->latest()->take(12)->get();
            $categories = Category::query()->orderBy('name')->get();
        } catch (\Throwable $e) {
            // If tables/models aren’t ready yet, keep the view safe
            $products   = collect();
            $categories = collect();
        }

        return view('home', compact('products', 'categories'));
    }

    /** Redirect based on user type (1 = admin, 0 = user) */
    public function redirect()
    {
        $user = Auth::user();

        $isAdmin =
            $user &&
            (
                (isset($user->type) && (int) $user->type === 1) ||
                (isset($user->usertype) && (string) $user->usertype === '1') ||
                (isset($user->is_admin) && (bool) $user->is_admin === true)
            );

        if ($isAdmin) {
            return redirect()->route('admin.dashboard');
        }

        // Prefer your custom user dashboard if present; otherwise Jetstream’s
        if (app('router')->has('dashboard.user')) {
            return redirect()->route('dashboard.user');
        }

        return redirect()->route('dashboard');
    }
}
