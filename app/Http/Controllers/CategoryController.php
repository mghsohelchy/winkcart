<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class CategoryController extends Controller
{
    public function index()
    {
        try {
            $categories = Category::query()->orderBy('name')->get();
        } catch (\Throwable $e) {
            $categories = collect();
        }
        return view('categories.index', compact('categories'));
    }

    public function show($id)
    {
        try {
            $category   = Category::query()->findOrFail($id);
            $products   = $category->products()->latest()->paginate(24);
            $categories = Category::query()->orderBy('name')->get();
        } catch (\Throwable $e) {
            $category   = (object)['id'=>$id,'name'=>'Category'];
            $products   = collect();
            $categories = collect();
        }

        return view('products.index', compact('products','categories','category'));
    }
}
