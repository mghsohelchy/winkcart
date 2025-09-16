<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class AdminCategoryController extends Controller
{
    /** GET /admin/categories → resources/views/dashboard/admin/categories/index.blade.php */
    public function index()
    {
        $categories = Category::orderBy('name')->paginate(20);
        return view('dashboard.admin.categories.index', compact('categories'));
    }

    /** GET /admin/categories/create → resources/views/dashboard/admin/categories/create.blade.php */
    public function create()
    {
        return view('dashboard.admin.categories.create');
    }

    /** POST /admin/categories */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:255',
            'slug'      => 'nullable|string|max:255|unique:categories,slug',
            'image_url' => 'nullable|string|max:255',
            'image'     => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('image')) {
            $data['image_url'] = $request->file('image')->store('categories', 'public');
        }

        Category::create($data);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category created.');
    }

    /** GET /admin/categories/{category}/edit → resources/views/dashboard/admin/categories/edit.blade.php */
    public function edit(Category $category)
    {
        return view('dashboard.admin.categories.edit', compact('category'));
    }

    /** PUT/PATCH /admin/categories/{category} */
    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:255',
            'slug'      => 'nullable|string|max:255|unique:categories,slug,' . $category->id,
            'image_url' => 'nullable|string|max:255',
            'image'     => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('image')) {
            $data['image_url'] = $request->file('image')->store('categories', 'public');
        }

        $category->update($data);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category updated.');
    }

    /** DELETE /admin/categories/{category} */
    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category deleted.');
    }

    /**
     * FRONTEND: Show all products under a given category (by slug).
     * GET /category/{slug} → resources/views/category/show.blade.php
     */
    public function show($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $products = $category->products()->paginate(12);

        return view('category.show', compact('category', 'products'));
    }
}
