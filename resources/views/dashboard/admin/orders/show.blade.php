@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages/dashboard-admin.css') }}">
@endpush

@section('content')
<div class="container py-4">

  <div class="d-flex align-items-center justify-content-between mb-3">
    <h1 class="mb-0">Order #{{ $order->id }}</h1>
    <div>
      <a href="{{ route('admin.orders.index') }}" class="btn btn-light">Back to Orders</a>
      <form action="{{ route('admin.orders.destroy', $order->id) }}" method="post" class="d-inline">
        @csrf @method('DELETE')
        <button class="btn btn-outline-danger"
                onclick="return confirm('Delete this order?')">Delete</button>
      </form>
    </div>
  </div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  {{-- Top summary --}}
  <div class="row g-3">
    <div class="col-md-4">
      <div class="card h-100">
        <div class="card-body">
          <h5 class="card-title">Customer</h5>
          <div class="small text-muted">Name</div>
          <div class="mb-2">{{ $order->user->name ?? $order->name }}</div>

          <div class="small text-muted">Email</div>
          <div class="mb-2">{{ $order->user->email ?? $order->email }}</div>

          <div class="small text-muted">Placed</div>
          <div>{{ optional($order->created_at)->format('M d, Y h:i A') }}</div>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card h-100">
        <div class="card-body">
          <h5 class="card-title">Payment</h5>
          <div class="small text-muted">Status</div>
          <div class="mb-3">
            <span class="badge bg-{{ $order->status === 'paid' ? 'success' : ($order->status === 'pending' ? 'warning' : 'secondary') }}">
              {{ ucfirst($order->status ?? 'pending') }}
            </span>
          </div>

          <div class="small text-muted">Total</div>
          <div class="fs-5">৳{{ number_format($order->total ?? 0, 0) }}</div>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card h-100">
        <div class="card-body">
          <h5 class="card-title">Update Status</h5>
          <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="post" class="d-flex gap-2">
            @csrf @method('PATCH')
            <select name="status" class="form-select">
              @php
                $statuses = ['pending' => 'Pending', 'paid' => 'Paid', 'processing' => 'Processing', 'shipped' => 'Shipped', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled'];
              @endphp
              @foreach($statuses as $value => $label)
                <option value="{{ $value }}" @selected(($order->status ?? 'pending') === $value)>{{ $label }}</option>
              @endforeach
            </select>
            <button class="btn btn-primary">Save</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  {{-- Items --}}
  <div class="card mt-4">
    <div class="card-body">
      <h5 class="card-title mb-3">Items</h5>

      <div class="table-responsive">
        <table class="table align-middle">
          <thead class="table-light">
            <tr>
              <th>Product</th>
              <th class="text-center" style="width: 120px;">Qty</th>
              <th class="text-end" style="width: 140px;">Price</th>
              <th class="text-end" style="width: 160px;">Subtotal</th>
            </tr>
          </thead>
          <tbody>
            @forelse(($order->items ?? []) as $item)
              <tr>
                <td>{{ $item->product->name ?? 'Product #'.$item->product_id }}</td>
                <td class="text-center">{{ $item->qty }}</td>
                <td class="text-end">৳{{ number_format($item->price, 0) }}</td>
                <td class="text-end">৳{{ number_format($item->subtotal, 0) }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="text-center text-muted py-4">No items in this order.</td>
              </tr>
            @endforelse
          </tbody>
          @if(($order->items ?? collect())->count())
          <tfoot>
            <tr>
              <th colspan="3" class="text-end">Total</th>
              <th class="text-end">৳{{ number_format($order->total ?? 0, 0) }}</th>
            </tr>
          </tfoot>
          @endif
        </table>
      </div>
    </div>
  </div>

</div>
@endsection
