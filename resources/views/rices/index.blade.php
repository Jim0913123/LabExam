@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h2 class="fw-bold text-dark mb-0">🍚 Rice Menu Management</h2>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('rices.create') }}" class="btn btn-primary btn-lg"><i class="fas fa-plus"></i> Add New Rice</a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Success!</strong> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($rices->count() > 0)
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Product Name</th>
                    <th>Price per kg</th>
                    <th>Stock (kg)</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rices as $rice)
                    <tr>
                        <td><strong>{{ $rice->name }}</strong></td>
                        <td>₱{{ number_format($rice->price, 2) }}</td>
                        <td>
                            <span class="badge {{ $rice->stock > 20 ? 'bg-success' : ($rice->stock > 0 ? 'bg-warning' : 'bg-danger') }}">
                                {{ $rice->stock }} kg
                            </span>
                        </td>
                        <td>{{ Str::limit($rice->description, 50) ?: 'N/A' }}</td>
                        <td>
                            <a href="{{ route('rices.edit', $rice) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('rices.destroy', $rice) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this rice product?')">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <div class="alert alert-info text-center py-5">
        <h4>No rice items yet</h4>
        <p>Start by adding a new rice product to your inventory.</p>
        <a href="{{ route('rices.create') }}" class="btn btn-primary btn-lg">Add First Rice</a>
    </div>
@endif
@endsection