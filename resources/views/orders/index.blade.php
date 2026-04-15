@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h2 class="fw-bold text-dark mb-0">📦 Order Management</h2>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('orders.create') }}" class="btn btn-primary btn-lg"><i class="fas fa-plus"></i> Create Order</a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Success!</strong> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($orders->count() > 0)
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Order ID</th>
                    <th>Customer Name</th>
                    <th>Items</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td><strong>#{{ $order->id }}</strong></td>
                        <td>{{ $order->user->name }}</td>
                        <td>
                            @foreach($order->orderItems as $item)
                                <span class="badge bg-light text-dark">{{ $item->rice->name }}: {{ $item->quantity }}kg</span>
                            @endforeach
                        </td>
                        <td>₱{{ number_format($order->total_amount, 2) }}</td>
                        <td>
                            @if($order->status == 'pending')
                                <span class="badge bg-warning">Pending</span>
                            @elseif($order->status == 'completed')
                                <span class="badge bg-success">Completed</span>
                            @else
                                <span class="badge bg-danger">Cancelled</span>
                            @endif
                        </td>
                        <td>{{ $order->created_at->format('M d, Y') }}</td>
                        <td>
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i> View
                            </a>
                            @if($order->status == 'pending')
                                <a href="{{ route('payments.create', $order) }}" class="btn btn-sm btn-success">
                                    <i class="fas fa-credit-card"></i> Pay
                                </a>
                            @endif
                            <form action="{{ route('orders.destroy', $order) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this order?')">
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
        <h4>No orders yet</h4>
        <p>Create your first order to get started.</p>
        <a href="{{ route('orders.create') }}" class="btn btn-primary btn-lg"><i class="fas fa-plus"></i> Create Order</a>
    </div>
@endif
@endsection