@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages/dashboard-admin.css') }}">
@endpush

@section('content')
<div class="container py-4">
  <h2 class="mb-3">Edit Category</h2>

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data" class="card p-3">
    @csrf
    @method('PUT')

    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" required value="{{ old('name', $category->name) }}">
      </div>
      <div class="col-md-6">
        <label class="form-label">Slug (optional)</label>
        <input type="text" name="slug" class="form-control" value="{{ old('slug', $category->slug) }}">
      </div>
    </div>

    <div class="mt-3">
      <label class="form-label">Replace Image</label>
      <input type="file" name="image" class="form-control">
      <small class="text-muted">Leave empty to keep existing.</small>
    </div>

    <div class="mt-3">
      <label class="form-label">Image URL</label>
      <input type="text" name="image_url" class="form-control" value="{{ old('image_url', $category->image_url) }}">
    </div>

    <div class="d-flex justify-content-between mt-4">
      <a href="{{ route('admin.categories.index') }}" class="btn btn-light">Back</a>
      <button class="btn btn-primary">Update Category</button>
    </div>
  </form>
</div>
@endsection
