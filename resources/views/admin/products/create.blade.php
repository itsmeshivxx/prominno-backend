@extends('admin.layout.main')

@section('content')

<div class="mb-3">
    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm">
        ← Back to Products
    </a>
</div>

<h4 class="fw-bold mb-4">Add Product</h4>

{{-- ✅ VALIDATION ERRORS --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.products.store') }}">
    @csrf

    {{-- Seller --}}
    <div class="mb-3">
        <label class="form-label fw-semibold">Seller</label>
        <select name="seller_id" class="form-select" required>
            <option value="">Select Seller</option>
            @foreach($sellers as $seller)
                <option value="{{ $seller->id }}"
                    {{ old('seller_id') == $seller->id ? 'selected' : '' }}>
                    {{ $seller->name }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Product Name --}}
    <div class="mb-3">
        <label class="form-label fw-semibold">Product Name</label>
        <input type="text"
               name="product_name"
               class="form-control"
               value="{{ old('product_name') }}"
               required>
    </div>

    {{-- Product Description --}}
    <div class="mb-4">
        <label class="form-label fw-semibold">Product Description</label>
        <textarea name="product_description"
                  class="form-control"
                  rows="3"
                  required>{{ old('product_description') }}</textarea>
    </div>

    <hr>

    {{-- Brands --}}
    <h5 class="fw-bold mb-3">Brands</h5>

    <div id="brand-wrapper">
        <div class="border rounded p-3 mb-3 bg-light">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Brand Name</label>
                    <input type="text"
                           name="brands[0][brand_name]"
                           class="form-control"
                           value="{{ old('brands.0.brand_name') }}"
                           required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Brand Detail</label>
                    <input type="text"
                           name="brands[0][brand_detail]"
                           class="form-control"
                           value="{{ old('brands.0.brand_detail') }}"
                           required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Price</label>
                    <input type="number"
                           name="brands[0][price]"
                           class="form-control"
                           value="{{ old('brands.0.price') }}"
                           required>
                </div>
            </div>
        </div>
    </div>

    <button type="button"
            class="btn btn-outline-primary btn-sm mb-4"
            onclick="addBrand()">
        + Add Another Brand
    </button>

    <br>

    <button class="btn btn-dark">
        Save Product
    </button>
</form>

<script>
let index = 1;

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
