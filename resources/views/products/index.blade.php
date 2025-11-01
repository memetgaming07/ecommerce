@extends('layouts.app')
@section('title','Products')
@section('content')
<div class="container py-5">
  <h1 class="text-center text-light mb-4 fw-semibold">🛍️ Our Products</h1>

  <div class="row">
    @foreach($products as $product)
      <div class="col-md-3 col-sm-6 mb-4">
        <div class="card bg-dark text-light shadow-lg border-0 h-100 rounded-4 overflow-hidden">
          @if($product->image)
            <img src="{{ asset('storage/'.$product->image) }}"
                 alt="{{ $product->name }}"
                 class="card-img-top"
                 style="height:180px;object-fit:cover;filter:brightness(0.9)">
          @else
            <div class="d-flex align-items-center justify-content-center bg-secondary"
                 style="height:180px;">
              <span class="text-muted">No Image</span>
            </div>
          @endif
          <div class="card-body d-flex flex-column justify-content-between">
            <div>
              <h5 class="card-title fw-semibold mb-2 text-white">{{ $product->name }}</h5>
              <p class="card-text text-info fw-bold mb-3">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            </div>
            <div class="mt-auto">
              <a href="{{ route('products.show',$product->slug) }}"
                 class="btn btn-outline-primary w-100 rounded-pill fw-semibold">
                🔍 View Details
              </a>
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  <div class="mt-4 d-flex justify-content-center">
    {{ $products->links() }}
  </div>
</div>
@endsection
