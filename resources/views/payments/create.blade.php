@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="fw-bold text-dark mb-0">💳 Process Payment</h2>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Complete Payment for Order #{{ $order->id }}</div>
            <div class="card-body">
                <div class="alert alert-info mb-4">
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> Order Summary</h5>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <p class="text-muted mb-1">Order ID:</p>
                        <h6 class="fw-bold">#{{ $order->id }}</h6>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted mb-1">Customer:</p>
                        <h6 class="fw-bold">{{ $order->user->name }}</h6>
                    </div>
                </div>

                <hr>

                <h6 class="fw-bold mb-3">Order Items:</h6>
                <div class="mb-4">
                    @foreach($order->orderItems as $item)
                        <div class="d-flex justify-content-between mb-2">
                            <span>{{ $item->rice->name }} ({{ $item->quantity }}kg @ ₱{{ number_format($item->price, 2) }}/kg)</span>
                            <span class="fw-bold">₱{{ number_format($item->total, 2) }}</span>
                        </div>
                    @endforeach
                </div>

                <hr>

                <div class="bg-light p-3 rounded mb-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Total Amount:</h5>
                        <h3 class="mb-0 text-success fw-bold">₱{{ number_format($order->total_amount, 2) }}</h3>
                    </div>
                </div>

                <form action="{{ route('payments.store', $order) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label fw-bold">Payment Amount (₱)</label>
                        <input type="number" step="0.01" name="amount" value="{{ $order->total_amount }}" class="form-control form-control-lg @error('amount') is-invalid @enderror" required>
                        @error('amount')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success btn-lg flex-grow-1">
                            <i class="fas fa-check-circle"></i> Confirm Payment
                        </button>
                        <a href="{{ route('orders.show', $order) }}" class="btn btn-secondary btn-lg">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div class="alert alert-secondary mt-4">
            <h6 class="fw-bold mb-2"><i class="fas fa-shield-alt"></i> Secure Payment</h6>
            <p class="mb-0 small">This payment will be recorded in the system. Ensure the amount is correct before confirming.</p>
        </div>
    </div>
</div>
@endsection