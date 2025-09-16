<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class SearchController extends Controller
{
    public function __invoke(Request $request)
    {
        $q = trim($request->get('q', ''));
        try {
            $products = $q === ''
                ? collect()
                : Product::query()
                    ->where('name','like',"%{$q}%")
                    ->orWhere('description','like',"%{$q}%")
                    ->latest()->take(24)->get();
        } catch (\Throwable $e) {
            $products = collect();
        }

        $categories = collect();
        return view('home', compact('products','categories'))->with('q',$q);
    }
}
