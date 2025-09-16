@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">{{ $category->name }}</h2>

    @if($products->count() > 0)
        <div class="row">
            @foreach($products as $product)
                <div class="col-md-3 mb-4">
                    <div class="card h-100 shadow-sm">
                        {{-- Product Image --}}
                        @if($product->image_url)
                            <img src="{{ asset('storage/' . $product->image_url) }}"
                                 class="card-img-top"
                                 alt="{{ $product->name }}">
                        @else
                            <img src="{{ asset('images/no-image.png') }}"
                                 class="card-img-top"
                                 alt="No image">
                        @endif

                        {{-- Product Details --}}
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title">{{ $product->name }}</h6>
                            <p class="mb-2">৳{{ number_format($product->price, 0) }}</p>
                            <a href="{{ route('product.show', $product->id) }}"
                               class="btn btn-primary btn-sm mt-auto">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-3">
            {{ $products->links() }}
        </div>
    @else
        <div class="alert alert-info">
            No products found in this category.
        </div>
    @endif
</div>
@endsection
