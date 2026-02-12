@extends('seller.layout.main')

@section('content')

<div class="row mb-4">
    <div class="col">
        <h3 class="fw-bold">Seller Dashboard</h3>
        <p class="text-muted mb-0">Welcome, {{ auth()->user()->name }}</p>
    </div>
</div>

<div class="row g-4">

    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="fw-bold">Products</h5>
                <p class="text-muted">Manage your products</p>
                <span class="badge bg-warning">Coming next</span>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="fw-bold">Reports</h5>
                <p class="text-muted">View product PDFs</p>
                <span class="badge bg-warning">Coming next</span>
            </div>
        </div>
    </div>

</div>

@endsection
