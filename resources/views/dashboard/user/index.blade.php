@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages/dashboard-user.css') }}">
@endpush

@section('content')
<div class="container py-4 user-dashboard">
  <h2 class="mb-4">Welcome, {{ auth()->user()->name ?? 'User' }} 👋</h2>

  {{-- Flash messages --}}
  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="row">
    {{-- Total orders --}}
    <div class="col-md-4 mb-3">
      <div class="card dash-card text-center">
        <div class="card-body">
          <h5 class="card-title">Total Orders</h5>
          <p class="dash-value">{{ $totalOrders ?? 0 }}</p>
        </div>
      </div>
    </div>

    {{-- Total spent --}}
    <div class="col-md-4 mb-3">
      <div class="card dash-card text-center">
        <div class="card-body">
          <h5 class="card-title">Total Spent</h5>
          <p class="dash-value">৳{{ number_format($totalSpent ?? 0, 0) }}</p>
        </div>
      </div>
    </div>

    {{-- Cart items --}}
    <div class="col-md-4 mb-3">
      <div class="card dash-card text-center">
        <div class="card-body">
          <h5 class="card-title">Items in Cart</h5>
          <p class="dash-value">{{ $cartCount ?? 0 }}</p>
          <a href="{{ route('cart.index') }}" class="btn btn-outline-primary btn-sm">View Cart</a>
        </div>
      </div>
    </div>
  </div>

  {{-- Recent orders (stub) --}}
  <div class="card mt-4">
    <div class="card-header">Recent Orders</div>
    <div class="card-body p-0">
      @if(($recentOrders ?? collect())->isEmpty())
        <p class="text-muted p-3 mb-0">You haven’t placed any orders yet.</p>
      @else
        <table class="table mb-0">
          <thead>
            <tr>
              <th>#</th>
              <th>Date</th>
              <th>Status</th>
              <th>Total</th>
            </tr>
          </thead>
          <tbody>
            @foreach($recentOrders as $order)
              <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->created_at->format('d M, Y') }}</td>
                <td>{{ ucfirst($order->status) }}</td>
                <td>৳{{ number_format($order->total, 0) }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      @endif
    </div>
  </div>
</div>
@endsection
