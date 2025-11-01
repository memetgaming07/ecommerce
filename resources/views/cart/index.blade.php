@extends('layouts.app')
@section('title','Cart')

@section('content')
<style>
  .cart-card {
    background-color: #1b1b2f;
    border: 1px solid #2e2e48;
    border-radius: 12px;
    padding: 20px;
    color: #f1f1f1;
    box-shadow: 0 3px 10px rgba(0,0,0,0.4);
  }
  .table-dark th, .table-dark td {
    vertical-align: middle;
  }
  .btn-outline-light:hover {
    background-color: #2e2e48;
    color: #fff;
  }
</style>

<div class="container py-4">
  <div class="cart-card">
    <h2 class="mb-4 fw-semibold"><i class="bi bi-cart4 me-2"></i>Keranjang Belanja</h2>

    @if(empty($cart))
      <div class="text-center text-secondary py-5">
        🛒 Keranjang masih kosong.
        <div class="mt-3">
          <a href="{{ route('products.index') }}" class="btn btn-outline-light">Lihat Produk</a>
        </div>
      </div>
    @else
      <div class="table-responsive">
        <table class="table table-dark table-hover align-middle">
          <thead>
            <tr class="text-secondary">
              <th>Produk</th>
              <th class="text-center">Harga</th>
              <th class="text-center">Qty</th>
              <th class="text-center">Subtotal</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            @foreach($cart as $id => $item)
              <tr>
                <td>
                  <div class="d-flex align-items-center">
                    @if($item['image'])
                      <img src="{{ asset('storage/'.$item['image']) }}"
                           style="width:60px;height:60px;object-fit:cover;border-radius:8px;"
                           class="me-3 shadow-sm">
                    @endif
                    <span class="fw-semibold">{{ $item['name'] }}</span>
                  </div>
                </td>
                <td class="text-center">Rp {{ number_format($item['price'],0,',','.') }}</td>
                <td class="text-center">
                  <form action="{{ route('cart.update', $id) }}" method="POST" class="d-inline-flex justify-content-center">
                    @csrf
                    <input type="number"
                           name="quantity"
                           value="{{ $item['quantity'] }}"
                           min="0"
                           class="form-control bg-dark text-light border-secondary w-50 text-center">
                    <button class="btn btn-sm btn-outline-primary ms-2">↻</button>
                  </form>
                </td>
                <td class="text-center fw-semibold text-success">
                  Rp {{ number_format($item['price'] * $item['quantity'],0,',','.') }}
                </td>
                <td class="text-center">
                  <form action="{{ route('cart.remove', $id) }}" method="POST">
                    @csrf
                    <button class="btn btn-sm btn-outline-danger">🗑</button>
                  </form>
                </td>
              </tr>
            @endforeach
            <tr class="border-top border-secondary">
              <td colspan="3" class="text-end fw-semibold">Total</td>
              <td colspan="2" class="fw-bold text-success">Rp {{ number_format($total,0,',','.') }}</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="d-flex justify-content-end gap-2 mt-4">
        <a href="{{ route('products.index') }}" class="btn btn-outline-light">
          ⬅ Lanjut Belanja
        </a>
        <a href="{{ route('checkout.index') }}" class="btn btn-success px-4">
          💳 Checkout
        </a>
      </div>
    @endif
  </div>
</div>
@endsection
