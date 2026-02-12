@extends('admin.layout.main')

@section('content')

<h4 class="fw-bold mb-3">Edit Seller</h4>

<form method="POST" action="{{ route('admin.sellers.update', $seller->id) }}">
@csrf
@method('PUT')

<div class="card shadow-sm border-0">
    <div class="card-body">

        <div class="row g-4">

            <div class="col-md-6">
                <label class="form-label fw-semibold">Name</label>
                <input type="text" name="name" class="form-control"
                       value="{{ $seller->name }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control"
                       value="{{ $seller->email }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Mobile</label>
                <input type="text" name="mobile" class="form-control"
                       value="{{ $seller->mobile }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Country</label>
                <input type="text" name="country" class="form-control"
                       value="{{ $seller->country }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">State</label>
                <input type="text" name="state" class="form-control"
                       value="{{ $seller->state }}" required>
            </div>

            {{-- SKILLS TEXTBOX --}}
            <div class="col-md-6">
                <label class="form-label fw-semibold">Skills</label>
                <input type="text"
                       name="skills"
                       class="form-control"
                       value="{{ implode(', ', $seller->skills ?? []) }}"
                       required>
                <small class="text-muted">
                    Enter skills separated by commas
                </small>
            </div>

        </div>

        <div class="mt-4">
            <button class="btn btn-dark">
                Update Seller
            </button>
            <a href="{{ route('admin.sellers.index') }}" class="btn btn-secondary ms-2">
                Cancel
            </a>
        </div>

    </div>
</div>

</form>

@endsection
