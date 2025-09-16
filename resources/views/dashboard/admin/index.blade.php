@extends('layouts.app')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages/dashboard-admin.css') }}">
@endpush

@section('content')

<div class="container py-4 admin-page">
  {{-- your admin content --}}


<div class="container py-4">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <h2 class="mb-0">Admin Dashboard</h2>
    <div>
      <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">+ Add Product</a>
      <a href="{{ route('admin.categories.create') }}" class="btn btn-outline-secondary btn-sm">+ Add Category</a>
    </div>
  </div>

  {{-- Widgets --}}
  <div class="row">
    <div class="col-md-4 mb-3">
      <div class="card shadow-sm">
        <div class="card-body text-center">
          <h6 class="text-muted">Products</h6>
          <div class="display-4">{{ $totalProducts ?? 0 }}</div>
          <a href="{{ route('admin.products.index') }}" class="btn btn-link">Manage</a>
        </div>
      </div>
    </div>
    <div class="col-md-4 mb-3">
      <div class="card shadow-sm">
        <div class="card-body text-center">
          <h6 class="text-muted">Categories</h6>
          <div class="display-4">{{ $totalCategories ?? 0 }}</div>
          <a href="{{ route('admin.categories.index') }}" class="btn btn-link">Manage</a>
        </div>
      </div>
    </div>
    <div class="col-md-4 mb-3">
      <div class="card shadow-sm">
        <div class="card-body text-center">
          <h6 class="text-muted">Orders</h6>
          <div class="display-4">{{ $totalOrders ?? 0 }}</div>
          <a href="{{ route('admin.orders.index') }}" class="btn btn-link">View Orders</a>
        </div>
      </div>
    </div>
  </div>

  {{-- Quick links --}}
  <div class="card mt-3">
    <div class="card-header">Quick Links</div>
    <div class="list-group list-group-flush">
      <a class="list-group-item list-group-item-action" href="{{ route('admin.products.index') }}">Products Table</a>
      <a class="list-group-item list-group-item-action" href="{{ route('admin.categories.index') }}">Categories Table</a>
      <a class="list-group-item list-group-item-action" href="{{ route('admin.orders.index') }}">Orders Table</a>
    </div>
  </div>
</div>
</div>
@endsection
