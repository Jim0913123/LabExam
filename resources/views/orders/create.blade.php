@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="fw-bold text-dark mb-0">➕ Create New Order</h2>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Select rice and quantity</div>
            <div class="card-body">
                <form id="orderForm" action="{{ route('orders.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label fw-bold">Select Rice Product</label>
                        <select name="rice_id" class="form-select form-select-lg @error('rice_id') is-invalid @enderror" required>
                            <option value="">-- Choose a rice product --</option>
                            @foreach($rices as $rice)
                                <option value="{{ $rice->id }}">{{ $rice->name }} - ₱{{ number_format($rice->price, 2) }}/kg (Stock: {{ $rice->stock }}kg)</option>
                            @endforeach
                        </select>
                        @error('rice_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Quantity (kilograms)</label>
                        <input type="number" name="quantity" class="form-control form-control-lg @error('quantity') is-invalid @enderror" placeholder="Enter quantity in kg" required min="1">
                        @error('quantity')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-check"></i> Create Order</button>
                        <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-lg"><i class="fas fa-times"></i> Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="successModalLabel">
                    <i class="fas fa-check-circle"></i> Order Created Successfully!
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="fas fa-shopping-cart text-success" style="font-size: 3rem;"></i>
                </div>
                <h4 class="text-center mb-3">Congratulations!</h4>
                <p class="text-center">Your order has been created successfully. You will now be redirected to the payment page to complete your order.</p>
                <div id="orderDetails" class="bg-light p-3 rounded">
                    <!-- Order details will be inserted here -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Stay on Page</button>
                <button type="button" id="proceedToPayment" class="btn btn-success">
                    <i class="fas fa-credit-card"></i> Proceed to Payment
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('orderForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const submitButton = this.querySelector('button[type="submit"]');
    const originalText = submitButton.innerHTML;
    
    // Show loading state
    submitButton.disabled = true;
    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating Order...';
    
    fetch(this.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show order details in modal
            const orderDetails = document.getElementById('orderDetails');
            orderDetails.innerHTML = `
                <div class="row">
                    <div class="col-6"><strong>Order ID:</strong></div>
                    <div class="col-6">#${data.order.id}</div>
                </div>
                <div class="row">
                    <div class="col-6"><strong>Product:</strong></div>
                    <div class="col-6">${data.order.rice_name}</div>
                </div>
                <div class="row">
                    <div class="col-6"><strong>Quantity:</strong></div>
                    <div class="col-6">${data.order.quantity} kg</div>
                </div>
                <div class="row">
                    <div class="col-6"><strong>Total Amount:</strong></div>
                    <div class="col-6 text-success fw-bold">PHP ${data.order.total_amount}</div>
                </div>
            `;
            
            // Set up redirect button
            document.getElementById('proceedToPayment').onclick = function() {
                window.location.href = data.redirect_url;
            };
            
            // Show success modal
            const modal = new bootstrap.Modal(document.getElementById('successModal'));
            modal.show();
        } else {
            // Show error message
            alert('Error creating order: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while creating your order. Please try again.');
    })
    .finally(() => {
        // Reset button state
        submitButton.disabled = false;
        submitButton.innerHTML = originalText;
    });
});
</script>
@endpush