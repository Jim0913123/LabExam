@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="fw-bold text-dark mb-0">📋 Order #{{ $order->id }} Details</h2>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Order Information</div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <p class="mb-2"><strong>Order ID:</strong></p>
                        <h5>#{{ $order->id }}</h5>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-2"><strong>Customer:</strong></p>
                        <h5>{{ $order->user->name }}</h5>
                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-md-6">
                        <p class="mb-2"><strong>Status:</strong></p>
                        <h5>
                            @if($order->status == 'pending')
                                <span class="badge bg-warning fs-6">Pending</span>
                            @elseif($order->status == 'completed')
                                <span class="badge bg-success fs-6">Completed</span>
                            @else
                                <span class="badge bg-danger fs-6">Cancelled</span>
                            @endif
                        </h5>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-2"><strong>Date:</strong></p>
                        <h5>{{ $order->created_at->format('M d, Y') }}</h5>
                    </div>
                </div>

                <hr>

                <h5 class="fw-bold mb-3">Order Items</h5>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Rice Name</th>
                                <th>Quantity</th>
                                <th>Price/kg</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->orderItems as $item)
                                <tr>
                                    <td class="fw-bold">{{ $item->rice->name }}</td>
                                    <td>{{ $item->quantity }} kg</td>
                                    <td>₱{{ number_format($item->price, 2) }}</td>
                                    <td><strong>₱{{ number_format($item->total, 2) }}</strong></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">Payment Summary</div>
            <div class="card-body">
                <div class="mb-4">
                    <p class="text-muted mb-2">Total Amount:</p>
                    <h4 class="fw-bold text-success">₱{{ number_format($order->total_amount, 2) }}</h4>
                </div>

                @if($order->status == 'pending')
                    <a href="{{ route('payments.create', $order) }}" class="btn btn-success btn-lg w-100 mb-2">
                        <i class="fas fa-credit-card"></i> Process Payment
                    </a>
                @endif

                <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-lg w-100">
                    <i class="fas fa-arrow-left"></i> Back to Orders
                </a>
            </div>
        </div>
    </div>
</div>
@endsection