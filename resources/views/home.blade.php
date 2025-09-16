@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages/home.css') }}">
@endpush

@section('content')
<div class="home-wrap">

  {{-- SEARCH BAR --}}
  <div class="top-search">
    <form action="{{ route('search') }}" method="GET" class="search-bar">
      <input type="text" name="q" value="{{ request('q') }}"
             placeholder="Search for products… e.g. phone, shoes, laptop">
      <button type="submit">Search</button>
    </form>
  </div>

  {{-- FLASH MESSAGES --}}
  <div class="container">
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
  </div>

  {{-- PRODUCTS GRID --}}
  <div class="container py-4">
    <div class="d-flex align-items-center justify-content-between mb-2">
      <h2 class="section-title mb-0">Latest Products</h2>
      {{-- Show all products CTA --}}
      <a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-sm">Show all products</a>
    </div>

    <div class="products-grid">
      @php use Illuminate\Support\Str; @endphp

      @forelse($products ?? [] as $p)
        @php
          $discount = 0;
          if ((int)($p->old_price) > (int)($p->price) && (int)$p->old_price > 0) {
              $discount = round((1 - ((int)$p->price / (int)$p->old_price)) * 100);
          }
        @endphp

        <a href="{{ route('products.show', $p->id) }}" class="product-card" title="{{ $p->name }}">
          <div class="thumb">
            {{-- use image_src + safe fallback --}}
            <img src="{{ $p->image_src }}"
                 alt="{{ $p->name }}"
                 onerror="this.onerror=null;this.src='{{ asset('images/placeholders/product.png') }}';">
            @if($discount > 0)
              <span class="badge">-{{ $discount }}%</span>
            @endif
          </div>
          <div class="info">
            <div class="title">{{ Str::limit($p->name, 50) }}</div>
            <div class="price">
              <span class="now">৳{{ number_format((int)$p->price, 0) }}</span>
              @if($discount > 0)
                <span class="old">৳{{ number_format((int)$p->old_price, 0) }}</span>
              @endif
            </div>
          </div>
        </a>
      @empty
        <p class="text-muted">No products available right now.</p>
      @endforelse
    </div>

    <div class="mt-3">
      {{ ($products instanceof \Illuminate\Pagination\AbstractPaginator) ? $products->withQueryString()->links() : '' }}
    </div>
  </div>

</div>
@endsection
