@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages/cart.css') }}">
@endpush

@section('content')
<div class="container py-4 cart-page">
  <h2 class="mb-4">Your Cart</h2>

  @if(($cart ?? collect())->isEmpty())
    <div class="alert alert-info">
      Your cart is empty. <a href="{{ route('products.index') }}">Start shopping</a>.
    </div>
  @else
    <div class="table-responsive">
      <table class="table align-middle cart-table">
        <thead>
          <tr>
            <th>Product</th>
            <th width="140">Price</th>
            <th width="120">Quantity</th>
            <th width="140">Subtotal</th>
            <th width="50"></th>
          </tr>
        </thead>
        <tbody>
          @php $grandTotal = 0; @endphp
          @foreach($cart as $item)
            @php
              $subtotal = $item->price * $item->qty;
              $grandTotal += $subtotal;
            @endphp
            <tr>
              <td>
                <div class="d-flex align-items-center">
                  <img src="{{ $item->image_url ?? asset('images/placeholders/product.png') }}"
                       class="cart-thumb mr-2"
                       alt="{{ $item->name }}">
                  <span>{{ $item->name }}</span>
                </div>
              </td>
              <td>৳{{ number_format($item->price, 0) }}</td>
              <td>
                <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-flex">
                  @csrf
                  @method('PATCH')
                  <input type="number" name="qty" value="{{ $item->qty }}" min="1" class="form-control form-control-sm qty-input">
                  <button class="btn btn-sm btn-outline-secondary ml-1">Update</button>
                </form>
              </td>
              <td>৳{{ number_format($subtotal, 0) }}</td>
              <td>
                <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger">&times;</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
        <tfoot>
          <tr>
            <td colspan="3" class="text-right font-weight-bold">Total</td>
            <td colspan="2" class="font-weight-bold">৳{{ number_format($grandTotal, 0) }}</td>
          </tr>
        </tfoot>
      </table>
    </div>

    <div class="d-flex justify-content-between mt-3">
      <a href="{{ route('products.index') }}" class="btn btn-outline-primary">Continue Shopping</a>
      <a href="{{ route('checkout.index') }}" class="btn btn-success">Proceed to Checkout</a>
    </div>
  @endif
</div>
@endsection
