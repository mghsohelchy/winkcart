@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages/dashboard-admin.css') }}">
@endpush

@section('content')
<div class="container py-4">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <h2 class="mb-0">Products</h2>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">+ Add Product</a>
  </div>

  <div class="card">
    <div class="table-responsive">
      <table class="table mb-0 align-middle">
        <thead class="thead-light">
          <tr>
            <th width="60">#</th>
            <th>Product</th>
            <th width="120">Category</th>
            <th width="100">Price</th>
            <th width="80">Stock</th>
            <th width="100">Status</th>
            <th width="160">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse(($products ?? []) as $p)
            <tr>
              <td>{{ $p->id }}</td>
              <td>
                <div class="d-flex align-items-center">
                  <img src="{{ $p->image_url ?? asset('images/placeholders/product.png') }}" width="40" height="40" class="rounded mr-2" alt="">
                  <div>
                    <div class="font-weight-600">{{ $p->name }}</div>
                    <small class="text-muted">Brand: {{ $p->brand ?? '—' }}</small>
                  </div>
                </div>
              </td>
              <td>{{ $p->category->name ?? '—' }}</td>
              <td>৳{{ number_format($p->price, 0) }}</td>
              <td>{{ $p->stock ?? 0 }}</td>
              <td>
                <span class="badge badge-{{ ($p->status ?? 'draft') === 'active' ? 'success' : 'secondary' }}">
                  {{ ucfirst($p->status ?? 'draft') }}
                </span>
              </td>
              <td>
                <a href="{{ route('admin.products.edit', $p->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this product?')">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="7" class="text-center text-muted p-4">No products yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="mt-3">
    {{ ($products instanceof \Illuminate\Pagination\AbstractPaginator) ? $products->links() : '' }}
  </div>
</div>
@endsection
