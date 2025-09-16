@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages/checkout.css') }}">
@endpush

@section('content')
<div class="container py-4 checkout-page">
  <h2 class="mb-4">Checkout</h2>

  <div class="row">
    {{-- Left: customer details --}}
    <div class="col-md-7">
      <form action="{{ route('checkout.place') }}" method="POST" class="checkout-form card p-3">
        @csrf
        <h5 class="mb-3">Billing Details</h5>

        <div class="form-group">
          <label for="name">Full Name</label>
          <input type="text" name="name" id="name" class="form-control" required>
        </div>

        <div class="form-group">
          <label for="email">Email Address</label>
          <input type="email" name="email" id="email" class="form-control" required>
        </div>

        <div class="form-group">
          <label for="address">Shipping Address</label>
          <textarea name="address" id="address" rows="3" class="form-control" required></textarea>
        </div>

        <div class="form-group">
          <label for="phone">Phone Number</label>
          <input type="text" name="phone" id="phone" class="form-control" required>
        </div>

        <h5 class="mt-4 mb-3">Payment Method</h5>
        <div class="form-check">
          <input type="radio" name="payment_method" id="cod" value="cod" class="form-check-input" checked>
          <label for="cod" class="form-check-label">Cash on Delivery</label>
        </div>
        <div class="form-check">
          <input type="radio" name="payment_method" id="card" value="card" class="form-check-input">
          <label for="card" class="form-check-label">Credit/Debit Card (demo)</label>
        </div>

        <button type="submit" class="btn btn-success btn-block mt-4">
          Place Order
        </button>
      </form>
    </div>

    {{-- Right: order summary --}}
    <div class="col-md-5">
      <div class="card p-3 order-summary">
        <h5 class="mb-3">Order Summary</h5>

        @php $grandTotal = 0; @endphp
        <ul class="list-group list-group-flush mb-3">
          @foreach(($cart ?? collect()) as $item)
            @php $subtotal = $item->price * $item->qty; $grandTotal += $subtotal; @endphp
            <li class="list-group-item d-flex justify-content-between align-items-center">
              <span>{{ $item->name }} × {{ $item->qty }}</span>
              <span>৳{{ number_format($subtotal, 0) }}</span>
            </li>
          @endforeach
        </ul>

        <div class="d-flex justify-content-between font-weight-bold">
          <span>Total</span>
          <span>৳{{ number_format($grandTotal, 0) }}</span>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
