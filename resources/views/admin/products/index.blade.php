@extends('layouts.layoutadmin')
@section('title', 'Admin - Products')

@section('content')
    <style>
        body {
            background-color: #1e1e2d !important;
            color: #f1f1f1 !important;
        }

        h1 {
            font-weight: 600;
            color: #fff;
            margin-bottom: 20px;
        }

        .card {
            background-color: #2a2a40;
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.4);
            padding: 20px;
        }

        .table {
            color: #f1f1f1;
            border-color: #3a3a55;
            background-color: #2a2a40;
        }

        .table tbody tr {
            background-color: #2a2a40;
        }

        .table tbody tr:nth-child(even) {
            background-color: #25253a;
        }

        .table td,
        .table th {
            border-color: #3a3a55;
        }

        .table-hover tbody tr:hover {
            background-color: #444466;
        }

        .table th {
            background-color: #34344a;
            color: #fff;
            border-bottom: 2px solid #555;
        }

        .table td {
            vertical-align: middle;
        }


        .btn {
            border-radius: 8px;
        }

        .btn-success {
            background-color: #28a745;
            border: none;
        }

        .btn-primary {
            background-color: #007bff;
            border: none;
        }

        .btn-danger {
            background-color: #dc3545;
            border: none;
        }

        .pagination {
            justify-content: center;
        }

        .pagination .page-link {
            background-color: #2a2a40;
            color: #fff;
            border: 1px solid #444;
        }

        .pagination .page-item.active .page-link {
            background-color: #007bff;
            border-color: #007bff;
        }

        .pagination .page-link:hover {
            background-color: #3b3b55;
        }
    </style>

    <div class="card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1>Admin - Products</h1>
            <a href="{{ route('admin.products.create') }}" class="btn btn-success">+ Create Product</a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td>
                                @if ($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="product"
                                        style="width:80px;height:50px;object-fit:cover;border-radius:6px;">
                                @else
                                    <span class="text-muted">No Image</span>
                                @endif
                            </td>
                            <td>{{ $product->name }}</td>
                            <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td>{{ $product->stock }}</td>
                            <td>
                                <a href="{{ route('admin.products.edit', $product->id) }}"
                                    class="btn btn-sm btn-primary me-1">Edit</a>
                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST"
                                    style="display:inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger"
                                        onclick="return confirm('Hapus produk?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Tidak ada produk yang tersedia</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $products->links() }}
        </div>
    </div>
@endsection
