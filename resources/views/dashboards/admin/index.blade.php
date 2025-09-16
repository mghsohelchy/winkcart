@extends('layouts.app')
@section('title','Admin Dashboard | Winkcart')

@section('content')
  <section class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">Admin Dashboard</h1>

    <div class="grid md:grid-cols-3 gap-6">
      <a href="{{ route('admin.products.index') }}" class="block bg-white border rounded-xl p-6 hover:shadow">
        <h3 class="font-semibold">Manage Products</h3>
        <p class="text-sm text-gray-600 mt-1">Add, edit, delete products</p>
      </a>
      <a href="{{ route('admin.categories.index') }}" class="block bg-white border rounded-xl p-6 hover:shadow">
        <h3 class="font-semibold">Manage Categories</h3>
        <p class="text-sm text-gray-600 mt-1">Add, edit, delete categories</p>
      </a>
      <a href="#" class="block bg-white border rounded-xl p-6 hover:shadow">
        <h3 class="font-semibold">Orders</h3>
        <p class="text-sm text-gray-600 mt-1">View recent orders</p>
      </a>
    </div>
  </section>
@endsection
