@extends('seller.layout.main')

@section('content')

<h4 class="fw-bold mb-3">Add Product</h4>

@if($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="POST" action="{{ route('seller.products.store') }}" enctype="multipart/form-data">
@csrf

<div class="mb-3">
    <label class="form-label">Product Name</label>
    <input type="text" name="product_name" class="form-control" required>
</div>

<div class="mb-3">
    <label class="form-label">Product Description</label>
    <textarea name="product_description" class="form-control" rows="3" required></textarea>
</div>

<hr>
<h5>Brands</h5>

<div id="brands-wrapper">
    <div class="row g-3 brand-row">
        <div class="col-md-3">
            <input type="text" name="brand_name[]" class="form-control" placeholder="Brand Name" required>
        </div>
        <div class="col-md-3">
            <input type="text" name="brand_detail[]" class="form-control" placeholder="Brand Detail" required>
        </div>
        <div class="col-md-2">
            <input type="number" name="price[]" class="form-control" placeholder="Price" required>
        </div>
        <div class="col-md-3">
            <input type="file" name="brand_image[]" class="form-control" required>
        </div>
        <div class="col-md-1 d-flex align-items-center">
            <button type="button" class="btn btn-danger remove-brand">X</button>
        </div>
    </div>
</div>

<button type="button" id="addBrand" class="btn btn-secondary mt-3">
    + Add Brand
</button>

<div class="mt-4">
    <button class="btn btn-primary">Save Product</button>
</div>

</form>

<script>
document.getElementById('addBrand').onclick = function () {
    const wrapper = document.getElementById('brands-wrapper');
    wrapper.insertAdjacentHTML('beforeend', wrapper.children[0].outerHTML);
};

document.addEventListener('click', function (e) {
    if (e.target.classList.contains('remove-brand')) {
        e.target.closest('.brand-row').remove();
    }
});
</script>

@endsection
