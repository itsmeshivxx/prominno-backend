@extends('seller.layout.main')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h4 class="fw-bold">My Products</h4>
    <a href="{{ route('seller.products.create') }}" class="btn btn-primary">
        + Add Product
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@foreach($products as $product)
<div class="card mb-3 shadow-sm">
    <div class="card-body">
        <h5 class="fw-bold">{{ $product->product_name }}</h5>
        <p>{{ $product->product_description }}</p>

        <strong>Brands:</strong>
        <ul>
            @foreach($product->brands as $brand)
                <li>{{ $brand->brand_name }} – ₹{{ $brand->price }}</li>
            @endforeach
        </ul>

        <div class="mt-3 d-flex gap-2">
            <a href="{{ route('seller.products.pdf', $product->id) }}"
               class="btn btn-outline-danger btn-sm" target="_blank">
                View PDF
            </a>

            <form method="POST"
                  action="{{ route('seller.products.delete', $product->id) }}"
                  onsubmit="return confirm('Are you sure?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-outline-dark btn-sm">
                    Delete
                </button>
            </form>
        </div>
    </div>
</div>
@endforeach

{{ $products->links() }}

@endsection
