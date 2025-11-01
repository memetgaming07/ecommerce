@extends('layouts.app')
@section('title', $product->name)

@section('content')
<div class="container py-4 text-light">
  <div class="row g-4 align-items-start">

    <!-- Gambar produk -->
    <div class="col-md-6 text-center">
      <div class="card bg-dark border-0 shadow-lg">
        @if($product->image)
          <img src="{{ asset('storage/'.$product->image) }}"
               class="card-img-top rounded-4"
               style="max-height:400px; object-fit:contain; background-color:#0d1117;">
        @else
          <div class="p-5 text-secondary">No Image Available</div>
        @endif
      </div>
    </div>

    <!-- Detail produk -->
    <div class="col-md-6">
      <div class="card bg-dark border-0 shadow-lg p-4">
        <h2 class="fw-semibold text-white mb-3">{{ $product->name }}</h2>

        <h4 class="text-success fw-bold mb-3">
          Rp {{ number_format($product->price, 0, ',', '.') }}
        </h4>

        <p class="text-secondary mb-4" style="line-height:1.6;">
          {{ $product->description ?: 'Tidak ada deskripsi untuk produk ini.' }}
        </p>

        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-flex gap-2 mt-3">
          @csrf
          <input type="number"
                 name="quantity"
                 value="1"
                 min="1"
                 class="form-control bg-dark text-light border-secondary w-25">
          <button class="btn btn-success px-4">
            🛒 Tambah ke Keranjang
          </button>
        </form>

        <div class="mt-4">
          <a href="{{ route('products.index') }}" class="btn btn-outline-light px-4">
            ⬅ Kembali ke Produk
          </a>
        </div>
      </div>
    </div>

  </div>
</div>
@endsection
