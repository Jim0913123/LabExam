@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="fw-bold text-dark mb-0">✏️ Edit Rice Product</h2>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Update the product information</div>
            <div class="card-body">
                <form action="{{ route('rices.update', $rice) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-bold">Rice Name</label>
                        <input type="text" name="name" value="{{ $rice->name }}" class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Price per kg (₱)</label>
                                <input type="number" step="0.01" name="price" value="{{ $rice->price }}" class="form-control @error('price') is-invalid @enderror" required>
                                @error('price')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Stock (kg)</label>
                                <input type="number" name="stock" value="{{ $rice->stock }}" class="form-control @error('stock') is-invalid @enderror" required>
                                @error('stock')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Description</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4">{{ $rice->description }}</textarea>
                        @error('description')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-check"></i> Update Rice</button>
                        <a href="{{ route('rices.index') }}" class="btn btn-secondary btn-lg"><i class="fas fa-times"></i> Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection