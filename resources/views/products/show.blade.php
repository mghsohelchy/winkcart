@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages/product-show.css') }}">
@endpush

@section('content')
<div class="container pd-wrap">
  <div class="pd-breadcrumb mb-2 small">
    <a href="{{ route('home') }}">Home</a> /
    @if(($product->category ?? null))
      <a href="{{ route('categories.show', $product->category->slug ?? $product->category->id) }}">
        {{ $product->category->name }}
      </a> /
    @endif
    <span class="text-muted">{{ \Illuminate\Support\Str::limit($product->name ?? 'Product', 60) }}</span>
  </div>

  <div class="row">
    <div class="col-md-5 mb-3">
      <div class="pd-gallery">
        <img src="{{ $product->image_src }}"
             alt="{{ $product->name ?? 'Product' }}"
             onerror="this.onerror=null;this.src='{{ asset('images/placeholders/product.png') }}';">
      </div>
    </div>

    <div class="col-md-7">
      <h1 class="pd-title">{{ $product->name ?? 'Product' }}</h1>

      <div class="pd-rating mb-2">
        @php $stars = (int)($product->rating ?? 4); @endphp
        @for($i=1; $i<=5; $i++)
          <i class="fa {{ $i <= $stars ? 'fa-star' : 'fa-star-o' }}"></i>
        @endfor
        <span class="text-muted small ml-1">{{ $product->rating_count ?? 1 }} Ratings</span>
      </div>

      <div class="pd-price">
        <div class="now">৳{{ number_format($product->price ?? 0, 0) }}</div>
        @if(!empty($product->old_price) && $product->old_price > ($product->price ?? 0))
          <div class="old">৳{{ number_format($product->old_price, 0) }}</div>
          <div class="off text-danger font-weight-bold">
            {{ -round((1 - (($product->price ?? 0)/$product->old_price))*100) }}%
          </div>
        @endif
      </div>

      <div class="mb-2">
        Brand: {{ $product->brand ?? 'No Brand' }}
        @if(!empty($product->color)) <span class="badge-option">{{ $product->color }}</span> @endif
      </div>

      <p class="text-muted">{{ $product->short_description ?? 'No short description available.' }}</p>

      <form action="{{ route('cart.add', $product->id ?? 0) }}" method="POST" class="pd-actions mt-3">
        @csrf
        <div class="d-flex align-items-center mb-3">
          <label class="mr-2 mb-0">Quantity</label>
          <div class="qty">
            <button type="button" onclick="this.nextElementSibling.stepDown()">−</button>
            <input type="number" name="qty" value="1" min="1">
            <button type="button" onclick="this.previousElementSibling.stepUp()">+</button>
          </div>
        </div>

        <div class="d-flex">
          <button formaction="{{ route('checkout.quick', $product->id ?? 0) }}" class="btn btn-buy mr-2">Buy Now</button>
          <button class="btn btn-cart">Add to Cart</button>
        </div>
      </form>

      <hr>
      <h6>Description</h6>
      <div class="text-secondary">{{ $product->description ?? 'No description provided.' }}</div>
    </div>
  </div>
</div>
@endsection
