@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="fw-bold text-dark mb-0">💳 Payment History</h2>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Success!</strong> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($payments->count() > 0)
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Payment ID</th>
                    <th>Order ID</th>
                    <th>Customer Name</th>
                    <th>Amount Paid</th>
                    <th>Status</th>
                    <th>Date & Time</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payments as $payment)
                    <tr>
                        <td><strong>#{{ $payment->id }}</strong></td>
                        <td>#{{ $payment->order->id }}</td>
                        <td>{{ $payment->order->user->name }}</td>
                        <td>₱{{ number_format($payment->amount, 2) }}</td>
                        <td>
                            <span class="badge bg-success">
                                <i class="fas fa-check-circle"></i> Paid
                            </span>
                        </td>
                        <td>{{ $payment->created_at->format('M d, Y • h:i A') }}</td>
                        <td>
                            <a href="{{ route('orders.show', $payment->order) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-file-invoice"></i> Receipt
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <div class="alert alert-info text-center py-5">
        <h4>No payments recorded yet</h4>
        <p>Payments will appear here once orders are processed.</p>
        <a href="{{ route('orders.index') }}" class="btn btn-primary btn-lg">View Orders</a>
    </div>
@endif
@endsection