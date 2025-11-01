@extends('layouts.layoutadmin')
@section('title','Create Product')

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
  <h1><i class="bi bi-plus-circle me-2"></i>Create Product</h1>

  <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
      <label for="name" class="form-label">Product Name</label>
      <input id="name" name="name" class="form-control" placeholder="Enter product name" required>
    </div>

    <div class="mb-3">
      <label for="category" class="form-label">Category</label>
      <select id="category" name="category_id" class="form-control">
        <option value="">-- none --</option>
        @foreach($categories as $cat)
          <option value="{{ $cat->id }}">{{ $cat->name }}</option>
        @endforeach
      </select>
    </div>

    <div class="mb-3">
      <label for="description" class="form-label">Description</label>
      <textarea id="description" name="description" class="form-control" rows="3" placeholder="Enter product description"></textarea>
    </div>

    <div class="row">
      <div class="col-md-6 mb-3">
        <label for="price" class="form-label">Price (Rp)</label>
        <input id="price" name="price" type="number" step="0.01" class="form-control" required placeholder="0.00">
      </div>
      <div class="col-md-6 mb-3">
        <label for="stock" class="form-label">Stock</label>
        <input id="stock" name="stock" type="number" class="form-control" required placeholder="0">
      </div>
    </div>

    <div class="mb-3">
      <label for="image" class="form-label">Product Image</label>
      <input id="image" name="image" type="file" class="form-control">
    </div>

    <div class="form-check mb-4">
      <input name="is_active" type="checkbox" value="1" id="active" class="form-check-input" checked>
      <label for="active" class="form-check-label">Active</label>
    </div>

    <div class="d-flex justify-content-end">
      <a href="{{ route('admin.products.index') }}" class="btn btn-secondary me-2">Cancel</a>
      <button class="btn btn-primary"><i class="bi bi-save me-1"></i> Save Product</button>
    </div>
  </form>
</div>
@endsection
