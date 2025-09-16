@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages/products.css') }}">
@endpush

@section('content')
<div class="container py-3 products-page">
  <div class="d-flex align-items-center justify-content-between mb-2">
    <h2 class="mb-0">All Products</h2>
    <form action="{{ route('products.index') }}" method="GET" class="form-inline d-none d-md-flex">
      <input type="text" name="q" value="{{ request('q') }}" class="form-control mr-2" placeholder="Search products…">
      <button class="btn btn-outline-secondary">Search</button>
    </form>
  </div>

  @if(isset($category))
    <p class="text-muted mb-2">Category: <strong>{{ $category->name }}</strong></p>
  @endif

  {{-- Filters row (placeholder – wire up later) --}}
  <div class="filters-wrap mb-3">
    <div class="btn-group btn-group-sm" role="group">
      <a href="{{ request()->fullUrlWithQuery(['sort'=>'latest']) }}" class="btn btn-light">Latest</a>
      <a href="{{ request()->fullUrlWithQuery(['sort'=>'low']) }}" class="btn btn-light">Price: Low</a>
      <a href="{{ request()->fullUrlWithQuery(['sort'=>'high']) }}" class="btn btn-light">Price: High</a>
    </div>
  </div>

  {{-- Grid --}}
  <div class="product-grid">
    @forelse(($products ?? []) as $p)
      <a href="{{ route('products.show', $p->id) }}" class="product-card" title="{{ $p->name }}">
        <div class="pc-thumb">
          <img src="{{ $p->image_src }}"
               alt="{{ $p->name }}"
               onerror="this.onerror=null;this.src='{{ asset('images/placeholders/product.png') }}';">
        </div>
        <div class="pc-body">
          <div class="pc-title" title="{{ $p->name }}">{{ \Illuminate\Support\Str::limit($p->name, 60) }}</div>

          <div class="pc-rating">
            @php $stars = (int)($p->rating ?? 4); @endphp
            @for($i=1; $i<=5; $i++)
              <i class="fa {{ $i <= $stars ? 'fa-star' : 'fa-star-o' }}"></i>
            @endfor
            <span class="count">{{ $p->rating_count ?? 1 }}</span>
          </div>

          <div class="pc-price">
            <span class="price">৳{{ number_format($p->price ?? 0, 0) }}</span>
            @if(!empty($p->old_price) && ($p->old_price > ($p->price ?? 0)))
              <span class="old">৳{{ number_format($p->old_price, 0) }}</span>
              <span class="off">{{ -round((1 - (($p->price ?? 0)/$p->old_price))*100) }}%</span>
            @endif
          </div>
        </div>
      </a>
    @empty
      <p class="text-muted">No products found.</p>
    @endforelse
  </div>

  <div class="mt-3">
    {{ ($products instanceof \Illuminate\Pagination\AbstractPaginator) ? $products->withQueryString()->links() : '' }}
  </div>
</div>
@endsection
