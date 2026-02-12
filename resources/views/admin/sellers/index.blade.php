@extends('admin.layout.main')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">

    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">
            ← Back to Dashboard
        </a>
        <h4 class="fw-bold mb-0">Sellers</h4>
    </div>

    <a href="{{ route('admin.sellers.create') }}" class="btn btn-dark">
        + Add Seller
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm border-0">
    <div class="card-body">

        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>Skills</th>
                    <th width="180">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sellers as $seller)
                    <tr>
                        <td>{{ $seller->id }}</td>
                        <td>{{ $seller->name }}</td>
                        <td>{{ $seller->email }}</td>
                        <td>{{ $seller->mobile }}</td>
                        <td>
                            @foreach($seller->skills ?? [] as $skill)
                                <span class="badge bg-primary">{{ $skill }}</span>
                            @endforeach
                        </td>
                        <td>
                            <a href="{{ route('admin.sellers.edit', $seller->id) }}"
                               class="btn btn-sm btn-primary">
                                Edit
                            </a>

                            <form action="{{ route('admin.sellers.delete', $seller->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Delete this seller?')">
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
                            No sellers found
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $sellers->links() }}

    </div>
</div>

@endsection
