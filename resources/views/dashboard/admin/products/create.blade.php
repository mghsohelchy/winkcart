@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages/dashboard-admin.css') }}">
@endpush

@section('content')
<div class="container py-4">
  <h2 class="mb-3">Add Product</h2>

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="card p-3">
    @csrf

    {{-- name + category --}}
    <div class="row g-3">
      <div class="col-md-6">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
      </div>
      <div class="col-md-6">
        <label>Category</label>
        <select name="category_id" class="form-control">
          <option value="">— None —</option>
          @foreach(($categories ?? []) as $c)
            <option value="{{ $c->id }}" @selected(old('category_id') == $c->id)>{{ $c->name }}</option>
          @endforeach
        </select>
      </div>
    </div>

    {{-- price/old_price/stock --}}
    <div class="row g-3 mt-2">
      <div class="col-md-4">
        <label>Price</label>
        <input type="number" name="price" class="form-control" required value="{{ old('price') }}">
      </div>
      <div class="col-md-4">
        <label>Old Price</label>
        <input type="number" name="old_price" class="form-control" value="{{ old('old_price') }}">
      </div>
      <div class="col-md-4">
        <label>Stock</label>
        <input type="number" name="stock" class="form-control" value="{{ old('stock', 0) }}">
      </div>
    </div>

    {{-- brand/color --}}
    <div class="row g-3 mt-2">
      <div class="col-md-6">
        <label>Brand</label>
        <input type="text" name="brand" class="form-control" value="{{ old('brand') }}">
      </div>
      <div class="col-md-6">
        <label>Color</label>
        <input type="text" name="color" class="form-control" value="{{ old('color') }}">
      </div>
    </div>

    <div class="mt-2">
      <label>Short Description</label>
      <input type="text" name="short_description" class="form-control" value="{{ old('short_description') }}">
    </div>

    <div class="mt-2">
      <label>Description</label>
      <textarea name="description" rows="4" class="form-control">{{ old('description') }}</textarea>
    </div>

    <div class="mt-2">
      <label>Status</label>
      <select name="status" class="form-control">
        <option value="active" @selected(old('status') === 'active')>Active</option>
        <option value="draft" @selected(old('status') === 'draft')>Draft</option>
      </select>
    </div>

    <div class="mt-3">
      <label>Upload Image</label>
      <input type="file" name="image" class="form-control">
      <small class="text-muted">JPG/PNG ≤ 4MB.</small>
    </div>

    <div class="mt-3">
      <label>Image URL (external)</label>
      <input type="url" name="image_url" class="form-control" placeholder="https://example.com/image.jpg" value="{{ old('image_url') }}">
    </div>

    <div class="d-flex justify-content-between mt-4">
      <a href="{{ route('admin.products.index') }}" class="btn btn-light">Cancel</a>
      <button class="btn btn-primary">Save Product</button>
    </div>
  </form>
</div>
@endsection
