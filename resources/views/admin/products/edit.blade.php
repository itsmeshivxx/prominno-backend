@extends('admin.layout.main')

@section('content')

<div class="mb-3">
    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm">
        ← Back to Products
    </a>
</div>

<h4 class="fw-bold mb-4">Edit Product</h4>

<form method="POST" action="{{ route('admin.products.update', $product->id) }}">
    @csrf
    @method('PUT')

    {{-- Product Name --}}
    <div class="mb-3">
        <label class="form-label fw-semibold">Product Name</label>
        <input type="text"
               name="product_name"
               class="form-control"
               value="{{ $product->product_name }}"
               required>
    </div>

    {{-- Product Description --}}
    <div class="mb-4">
        <label class="form-label fw-semibold">Product Description</label>
        <textarea name="product_description"
                  class="form-control"
                  rows="3"
                  required>{{ $product->product_description }}</textarea>
    </div>

    <hr>

    {{-- Brands --}}
    <h5 class="fw-bold mb-3">Brands</h5>

    <div id="brand-wrapper">
        @foreach($product->brands as $index => $brand)
            <div class="border rounded p-3 mb-3 bg-light">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Brand Name</label>
                        <input type="text"
                               name="brands[{{ $index }}][brand_name]"
                               class="form-control"
                               value="{{ $brand->brand_name }}"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Brand Detail</label>
                        <input type="text"
                               name="brands[{{ $index }}][brand_detail]"
                               class="form-control"
                               value="{{ $brand->brand_detail }}"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Price</label>
                        <input type="number"
                               name="brands[{{ $index }}][price]"
                               class="form-control"
                               value="{{ $brand->price }}"
                               required>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <button type="button"
            class="btn btn-outline-primary btn-sm mb-4"
            onclick="addBrand()">
        + Add Another Brand
    </button>

    <br>

    <button class="btn btn-dark">
        Update Product
    </button>

</form>

<script>
let index = {{ $product->brands->count() }};

function addBrand() {
    const html = `
        <div class="border rounded p-3 mb-3 bg-light">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Brand Name</label>
                    <input type="text"
                           name="brands[${index}][brand_name]"
                           class="form-control"
                           required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Brand Detail</label>
                    <input type="text"
                           name="brands[${index}][brand_detail]"
                           class="form-control"
                           required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Price</label>
                    <input type="number"
                           name="brands[${index}][price]"
                           class="form-control"
                           required>
                </div>
            </div>
        </div>
    `;
    document.getElementById('brand-wrapper').insertAdjacentHTML('beforeend', html);
    index++;
}
</script>

@endsection
