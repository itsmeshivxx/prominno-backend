@extends('admin.layout.main')

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">
            ← Back to Dashboard
        </a>
        <h4 class="fw-bold mb-0">All Products</h4>
    </div>

    <a href="{{ route('admin.products.create') }}" class="btn btn-dark">
        + Add Product
    </a>
</div>

{{-- Success Message --}}
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

{{-- Products Table --}}
<div class="card shadow-sm border-0">
    <div class="card-body">

        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Product</th>
                    <th>Seller</th>
                    <th>Brands</th>
                    <th>Total Price</th>
                    <th width="220">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>

                        <td>
                            <strong>{{ $product->product_name }}</strong><br>
                            <small class="text-muted">
                                {{ $product->product_description }}
                            </small>
                        </td>

                        <td>{{ $product->seller->name ?? 'N/A' }}</td>

                        <td>
                            @foreach($product->brands as $brand)
                                <span class="badge bg-secondary">
                                    {{ $brand->brand_name }}
                                </span>
                            @endforeach
                        </td>

                        <td>
                            ₹{{ number_format($product->brands->sum('price'), 2) }}
                        </td>

                        <td>
                            <a href="{{ route('admin.products.edit', $product->id) }}"
                               class="btn btn-sm btn-primary">
                                Edit
                            </a>

                            <a href="{{ route('admin.products.pdf', $product->id) }}"
                               class="btn btn-sm btn-outline-danger"
                               target="_blank">
                                PDF
                            </a>

                            <form action="{{ route('admin.products.delete', $product->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Delete this product?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            No products found
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $products->links() }}

    </div>
</div>

@endsection
