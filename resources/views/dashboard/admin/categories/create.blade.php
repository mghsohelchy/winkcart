@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages/dashboard-admin.css') }}">
@endpush

@section('content')
<div class="container py-4">
  <h2 class="mb-3">Add Category</h2>

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="card p-3">
    @csrf

    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
      </div>
      <div class="col-md-6">
        <label class="form-label">Slug (optional)</label>
        <input type="text" name="slug" class="form-control" value="{{ old('slug') }}">
      </div>
    </div>

    <div class="mt-3">
      <label class="form-label">Image</label>
      <input type="file" name="image" class="form-control">
      <small class="text-muted">JPG/PNG ≤ 4MB.</small>
    </div>

    <div class="mt-3">
      <label class="form-label">Image URL (optional)</label>
      <input type="text" name="image_url" class="form-control" value="{{ old('image_url') }}">
    </div>

    <div class="d-flex justify-content-between mt-4">
      <a href="{{ route('admin.categories.index') }}" class="btn btn-light">Cancel</a>
      <button class="btn btn-primary">Save Category</button>
    </div>
  </form>
</div>
@endsection
