@extends('admin.layout.main')

@section('content')

<div class="row mb-4">
    <div class="col">
        <h3 class="fw-bold">Admin Dashboard</h3>
        <p class="text-muted mb-0">
            Welcome back, {{ auth()->user()->name }}
        </p>
    </div>
</div>

<div class="row g-4">

    <!-- Sellers -->
    <div class="col-md-4">
        <a href="{{ route('admin.sellers.index') }}" class="text-decoration-none">
            <div class="card shadow-sm border-0 h-100 dashboard-card">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3">
                        <i class="bi bi-people-fill fs-1 text-primary"></i>
                    </div>
                    <div>
                        <h5 class="mb-1 text-dark">Sellers</h5>
                        <p class="mb-0 text-muted">Create, edit and delete sellers</p>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <!-- Products -->
    <div class="col-md-4">
        <a href="{{ route('admin.products.index') }}" class="text-decoration-none">
            <div class="card shadow-sm border-0 h-100 dashboard-card">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3">
                        <i class="bi bi-box-seam fs-1 text-success"></i>
                    </div>
                    <div>
                        <h5 class="mb-1 text-dark">Products</h5>
                        <p class="mb-0 text-muted">View all seller products</p>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <!-- Reports -->
    <div class="col-md-4">
        <a href="{{ route('admin.products.index') }}" class="text-decoration-none">
            <div class="card shadow-sm border-0 h-100 dashboard-card">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3">
                        <i class="bi bi-file-earmark-pdf fs-1 text-danger"></i>
                    </div>
                    <div>
                        <h5 class="mb-1 text-dark">Reports</h5>
                        <p class="mb-0 text-muted">Product PDF reports</p>
                    </div>
                </div>
            </div>
        </a>
    </div>

</div>

{{-- Hover animation --}}
<style>
.dashboard-card {
    transition: all 0.25s ease-in-out;
}
.dashboard-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.15);
}
</style>

@endsection
