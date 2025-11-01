@extends('layouts.layoutadmin')
@section('title','Edit Product')

@section('content')
<style>
  .card {
    background-color: #2a2a40;
    border: none;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.4);
    padding: 25px;
    max-width: 700px;
    margin: 0 auto;
  }

  .card h1 {
    color: #fff;
    font-weight: 600;
    margin-bottom: 25px;
  }

  label {
    font-weight: 500;
    color: #ddd;
    margin-bottom: 6px;
  }

  .form-control, select, textarea, input[type="number"], input[type="file"] {
    background-color: #1f1f2e !important;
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

  .form-check-label {
    color: #ddd;
  }
</style>

<div class="card">
  <h1><i class="bi bi-pencil-square me-2"></i>Edit Product</h1>

  <form method="POST" action="{{ route('admin.products.update', $product->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
      <label for="name" class="form-label">Product Name</label>
      <input id="name" name="name" class="form-control" value="{{ $product->name }}" required>
    </div>

    <div class="mb-3">
      <label for="category" class="form-label">Category</label>
      <select id="category" name="category_id" class="form-control">
        <option value="">-- none --</option>
        @foreach($categories as $cat)
          <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>
            {{ $cat->name }}
          </option>
        @endforeach
      </select>
    </div>

    <div class="mb-3">
      <label for="description" class="form-label">Description</label>
      <textarea id="description" name="description" class="form-control" rows="3">{{ $product->description }}</textarea>
    </div>

    <div class="row">
      <div class="col-md-6 mb-3">
        <label for="price" class="form-label">Price (Rp)</label>
        <input id="price" name="price" type="number" step="0.01" class="form-control" value="{{ $product->price }}" required>
      </div>
      <div class="col-md-6 mb-3">
        <label for="stock" class="form-label">Stock</label>
        <input id="stock" name="stock" type="number" class="form-control" value="{{ $product->stock }}" required>
      </div>
    </div>

    <div class="mb-3">
      <label for="image" class="form-label">Product Image</label>
      <input id="image" name="image" type="file" class="form-control">
      @if($product->image)
        <div class="mt-3">
          <img src="{{ asset('storage/'.$product->image) }}" alt="Product Image" class="rounded shadow-sm" style="width:120px;height:80px;object-fit:cover">
        </div>
      @endif
    </div>

    <div class="form-check mb-4">
      <input name="is_active" type="checkbox" value="1" id="active" class="form-check-input" {{ $product->is_active ? 'checked' : '' }}>
      <label for="active" class="form-check-label">Active</label>
    </div>

    <div class="d-flex justify-content-end">
      <a href="{{ route('admin.products.index') }}" class="btn btn-secondary me-2">Cancel</a>
      <button class="btn btn-primary"><i class="bi bi-save me-1"></i> Save Changes</button>
    </div>
  </form>
</div>
@endsection
