@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages/dashboard-admin.css') }}">
@endpush

@section('content')
<div class="container py-4">
  <h1 class="mb-3">Orders</h1>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="table-responsive bg-white rounded shadow-sm">
    <table class="table align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th style="width: 100px;">Order #</th>
          <th>User</th>
          <th>Total</th>
          <th>Status</th>
          <th style="width: 180px;">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse(($orders ?? []) as $order)
          <tr>
            <td>#{{ $order->id }}</td>
            <td>{{ $order->user->name ?? 'Guest' }}</td>
            <td>৳{{ number_format($order->total ?? 0, 0) }}</td>
            <td>
              <span class="badge bg-{{ $order->status === 'paid' ? 'success' : ($order->status === 'pending' ? 'warning' : 'secondary') }}">
                {{ ucfirst($order->status ?? 'pending') }}
              </span>
            </td>
            <td>
              <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary">View</a>
              <form action="{{ route('admin.orders.destroy', $order->id) }}" method="post" class="d-inline">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this order?')">Delete</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="text-center text-muted py-4">No orders found.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
