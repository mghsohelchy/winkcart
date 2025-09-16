<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminProductController extends Controller
{
    /** GET /admin/products */
    public function index()
    {
        $products = Product::latest()->paginate(20);
        return view('dashboard.admin.products.table', compact('products'));
    }

    /** GET /admin/products/create */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('dashboard.admin.products.create', compact('categories'));
    }

    /** POST /admin/products */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'              => 'required|string|max:255',
            'category_id'       => 'nullable|exists:categories,id',
            'price'             => 'required|integer|min:0',
            'old_price'         => 'nullable|integer|min:0',
            'stock'             => 'nullable|integer|min:0',
            'brand'             => 'nullable|string|max:255',
            'color'             => 'nullable|string|max:100',
            'short_description' => 'nullable|string|max:255',
            'description'       => 'nullable|string',
            'status'            => 'required|in:active,draft',
            'image_url'         => 'nullable|string|max:1000',
            'image'             => 'nullable|image|max:4096',
        ]);

        // File upload wins over URL
        if ($request->hasFile('image')) {
            $data['image_url'] = Storage::url(
                $request->file('image')->store('products', 'public')
            );
        }

        Product::create($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product created successfully.');
    }

    /** GET /admin/products/{product}/edit */
    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        return view('dashboard.admin.products.edit', compact('product', 'categories'));
    }

    /** PUT/PATCH /admin/products/{product} */
    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name'              => 'required|string|max:255',
            'category_id'       => 'nullable|exists:categories,id',
            'price'             => 'required|integer|min:0',
            'old_price'         => 'nullable|integer|min:0',
            'stock'             => 'nullable|integer|min:0',
            'brand'             => 'nullable|string|max:255',
            'color'             => 'nullable|string|max:100',
            'short_description' => 'nullable|string|max:255',
            'description'       => 'nullable|string',
            'status'            => 'required|in:active,draft',
            'image_url'         => 'nullable|string|max:1000',
            'image'             => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('image')) {
            $data['image_url'] = Storage::url(
                $request->file('image')->store('products', 'public')
            );
        }

        $product->update($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    /** DELETE /admin/products/{product} */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product deleted.');
    }
}
