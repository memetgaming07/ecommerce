@extends('layouts.app')
@section('title','Checkout')

@section('content')
<style>
  .checkout-card {
    background-color: #1b1b2f;
    border: 1px solid #2e2e48;
    border-radius: 12px;
    padding: 25px;
    color: #f1f1f1;
    box-shadow: 0 3px 10px rgba(0,0,0,0.4);
    max-width: 700px;
    margin: 0 auto;
  }

  label {
    color: #ddd;
    font-weight: 500;
  }

  .form-control, textarea, input {
    background-color: #2a2a40 !important;
    color: #f1f1f1 !important;
    border: 1px solid #3a3a55 !important;
    border-radius: 8px !important;
  }

  .form-control:focus {
    background-color: #25253b !important;
    box-shadow: 0 0 0 2px rgba(0,123,255,0.25);
    border-color: #007bff !important;
  }

  .btn-primary {
    background-color: #007bff;
    border: none;
    border-radius: 8px;
    padding: 10px 20px;
    font-weight: 500;
  }

  .btn-primary:hover {
    background-color: #0069d9;
  }

  .btn-outline-light {
    border-radius: 8px;
    border: 1px solid #555;
    color: #eee;
  }

  .btn-outline-light:hover {
    background-color: #2e2e48;
  }
</style>

<div class="checkout-card mt-5">
  <h2 class="mb-4 fw-semibold"><i class="bi bi-credit-card me-2"></i>Checkout</h2>

  @if(empty($cart))
    <div class="text-center text-secondary py-5">
      🛒 Keranjang masih kosong.
      <div class="mt-3">
        <a href="{{ route('products.index') }}" class="btn btn-outline-light">Lihat Produk</a>
      </div>
    </div>
  @else
    <form method="POST" action="{{ route('checkout.store') }}">
      @csrf
      <div class="mb-3">
        <label for="shipping_address" class="form-label">Alamat Pengiriman</label>
        <textarea id="shipping_address" name="shipping_address" rows="3" class="form-control" required placeholder="Masukkan alamat lengkap Anda">{{ old('shipping_address') }}</textarea>
      </div>

      <div class="mb-4">
        <label for="phone" class="form-label">Nomor Telepon / HP</label>
        <input id="phone" type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">
      </div>

      <div class="d-flex justify-content-between align-items-center border-top border-secondary pt-3">
        <h4 class="text-success fw-semibold mb-0">Total: Rp {{ number_format($total,0,',','.') }}</h4>
        <div>
          <a href="{{ route('cart.index') }}" class="btn btn-outline-light me-2">⬅ Kembali</a>
          <button class="btn btn-primary"><i class="bi bi-bag-check me-1"></i>Place Order</button>
        </div>
      </div>
    </form>
  @endif
</div>
@endsection
