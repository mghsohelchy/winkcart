<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q    = trim($request->get('q',''));
        $sort = $request->get('sort');

        try {
            $query = Product::query();

            if ($q !== '') {
                $query->where(function ($x) use ($q) {
                    $x->where('name','like',"%{$q}%")
                      ->orWhere('description','like',"%{$q}%");
                });
            }

            if ($sort === 'low') {
                $query->orderBy('price');
            } elseif ($sort === 'high') {
                $query->orderByDesc('price');
            } else {
                $query->latest();
            }

            $products   = $query->paginate(24);
            $categories = Category::query()->orderBy('name')->get();
        } catch (\Throwable $e) {
            $products   = collect();  // keep view safe
            $categories = collect();
        }

        return view('products.index', compact('products','categories'));
    }

    public function show($id)
    {
        try {
            $product = Product::query()->findOrFail($id);
            $categories = Category::query()->orderBy('name')->get();
        } catch (\Throwable $e) {
            // fallback placeholder object
            $product = (object)[
                'id' => $id,
                'name' => 'Sample Product',
                'price' => 0,
                'old_price' => null,
                'brand' => 'No Brand',
                'color' => null,
                'image_url' => null,
                'short_description' => null,
                'description' => null,
            ];
            $categories = collect();
        }

        return view('products.show', compact('product','categories'));
    }
}
