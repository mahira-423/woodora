@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Checkout</h2>
    
    <div class="row">
        <div class="col-lg-8">
            <!-- Shipping Address -->
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Shipping Address</h5>
                    <form id="checkoutForm">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">First Name *</label>
                                <input type="text" name="shipping_first_name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Last Name *</label>
                                <input type="text" name="shipping_last_name" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address *</label>
                            <input type="text" name="shipping_address" class="form-control" required>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">City *</label>
                                <input type="text" name="shipping_city" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">State *</label>
                                <input type="text" name="shipping_state" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">ZIP Code *</label>
                                <input type="text" name="shipping_zip" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Country *</label>
                            <input type="text" name="shipping_country" class="form-control" value="United States" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone *</label>
                            <input type="tel" name="shipping_phone" class="form-control" required>
                        </div>
                        
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="billingSame" checked>
                            <label class="form-check-label" for="billingSame">
                                Billing address is the same as shipping address
                            </label>
                        </div>
                        
                        <!-- Billing Address (Hidden by default) -->
                        <div id="billingAddress" style="display: none;">
                            <h6 class="mb-3">Billing Address</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">First Name *</label>
                                    <input type="text" name="billing_first_name" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Last Name *</label>
                                    <input type="text" name="billing_last_name" class="form-control">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Address *</label>
                                <input type="text" name="billing_address" class="form-control">
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">City *</label>
                                    <input type="text" name="billing_city" class="form-control">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">State *</label>
                                    <input type="text" name="billing_state" class="form-control">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">ZIP Code *</label>
                                    <input type="text" name="billing_zip" class="form-control">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Country *</label>
                                <input type="text" name="billing_country" class="form-control" value="United States">
                            </div>
                        </div>
                        
                        <!-- Payment Method -->
                        <h5 class="card-title mt-4">Payment Method</h5>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod" checked>
                                <label class="form-check-label" for="cod">
                                    Cash on Delivery
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="creditCard" value="credit_card">
                                <label class="form-check-label" for="creditCard">
                                    Credit Card
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="paypal" value="paypal">
                                <label class="form-check-label" for="paypal">
                                    PayPal
                                </label>
                            </div>
                        </div>
                        
                        <!-- Order Notes -->
                        <div class="mb-4">
                            <label class="form-label">Order Notes (Optional)</label>
                            <textarea name="notes" class="form-control" rows="3" placeholder="Special instructions for your order..."></textarea>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <!-- Order Summary -->
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Order Summary</h5>
                    <div class="order-items mb-3">
                        @foreach($cartItems as $item)
                        <div class="d-flex justify-content-between mb-2">
                            <div>
                                <span>{{ $item->quantity }}x</span>
                                <span>{{ $item->product->name }}</span>
                            </div>
                            <span>${{ number_format($item->total, 2) }}</span>
                        </div>
                        @endforeach
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span>${{ number_format($subtotal, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tax (10%)</span>
                        <span>${{ number_format($tax, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Shipping</span>
                        <span>${{ number_format($shipping, 2) }}</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-4">
                        <strong>Total</strong>
                        <strong>${{ number_format($total, 2) }}</strong>
                    </div>
                    
                    <div class="d-grid">
                        <button type="button" class="btn btn-primary btn-lg" onclick="processCheckout()">
                            Place Order
                        </button>
                    </div>
                    
                    <div class="mt-3 text-center">
                        <a href="{{ route('cart.index') }}" class="text-muted">
                            <i class="fas fa-arrow-left me-1"></i>Return to Cart
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('billingSame').addEventListener('change', function() {
    const billingAddress = document.getElementById('billingAddress');
    if (!this.checked) {
        billingAddress.style.display = 'block';
        // Make billing fields required
        billingAddress.querySelectorAll('input').forEach(input => {
            input.required = true;
        });
    } else {
        billingAddress.style.display = 'none';
        // Remove required from billing fields
        billingAddress.querySelectorAll('input').forEach(input => {
            input.required = false;
        });
    }
});

function processCheckout() {
    const form = document.getElementById('checkoutForm');
    const formData = new FormData(form);
    
    // Add billing_same value
    formData.append('billing_same', document.getElementById('billingSame').checked ? 1 : 0);
    
    // Convert to JSON
    const data = {};
    formData.forEach((value, key) => {
        data[key] = value;
    });
    
    fetch('/checkout/process', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => {
        if (response.redirected) {
            window.location.href = response.url;
            return;
        }
        return response.json();
    })
    .then(data => {
        if (data && data.redirect) {
            window.location.href = data.redirect;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred. Please try again.');
    });
}
</script>
@endsection