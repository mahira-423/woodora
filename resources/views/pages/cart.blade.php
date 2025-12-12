@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Shopping Cart</h2>
    
    @if($cartItems && $cartItems->count() > 0)
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cartItems as $item)
                                <tr id="cart-item-{{ $item->id }}">
                                    <td>
                                        <div class="d-flex">
                                            <img src="{{ $item->product->image }}" class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover;" alt="{{ $item->product->name }}">
                                            <div class="ms-3">
                                                <h6 class="mb-1">{{ $item->product->name }}</h6>
                                                <small class="text-muted">{{ $item->product->category }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>${{ number_format($item->price, 2) }}</td>
                                    <td>
                                        <div class="input-group" style="width: 140px;">
                                            <button class="btn btn-outline-secondary" type="button" onclick="updateQuantity({{ $item->id }}, -1)">-</button>
                                            <input type="text" class="form-control text-center" id="quantity-{{ $item->id }}" value="{{ $item->quantity }}" readonly style="width: 60px;">
                                            <button class="btn btn-outline-secondary" type="button" onclick="updateQuantity({{ $item->id }}, 1)">+</button>
                                        </div>
                                    </td>
                                    <td id="item-total-{{ $item->id }}">${{ number_format($item->total, 2) }}</td>
                                    <td>
                                        <button class="btn btn-danger btn-sm" onclick="removeFromCart({{ $item->id }})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('products') }}" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                        </a>
                        <form action="{{ route('cart.clear') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Are you sure?')">
                                <i class="fas fa-trash me-2"></i>Clear Cart
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4 mt-4 mt-lg-0">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Order Summary</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span id="cart-subtotal">${{ number_format($subtotal, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tax (10%)</span>
                        <span id="cart-tax">${{ number_format($tax, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping</span>
                        <span id="cart-shipping">${{ number_format($shipping, 2) }}</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-4">
                        <strong>Total</strong>
                        <strong id="cart-total">${{ number_format($total, 2) }}</strong>
                    </div>
                    <a href="{{ route('checkout.index') }}" class="btn btn-primary btn-lg w-100">
                        Proceed to Checkout
                    </a>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="text-center py-5">
        <i class="fas fa-shopping-cart fa-4x text-muted mb-4"></i>
        <h4 class="text-muted">Your cart is empty</h4>
        <p class="text-muted mb-4">Add some items to your cart to continue shopping.</p>
        <a href="{{ route('products') }}" class="btn btn-primary">
            <i class="fas fa-shopping-bag me-2"></i>Start Shopping
        </a>
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
async function updateQuantity(itemId, change) {
    try {
        const quantityInput = document.getElementById(`quantity-${itemId}`);
        let currentQuantity = parseInt(quantityInput.value);
        const newQuantity = currentQuantity + change;
        
        // Allow unlimited quantity (no max limit, minimum 1)
        if (newQuantity >= 1) {
            const response = await fetch(`/cart/update/${itemId}`, {
                method: 'POST', // Changed from PUT to POST
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    quantity: newQuantity,
                    _method: 'PUT' // Laravel method spoofing
                })
            });
            
            const data = await response.json();
            
            if (data.success) {
                // Update quantity display
                quantityInput.value = newQuantity;
                
                // Update item total
                document.getElementById(`item-total-${itemId}`).textContent = `$${data.item_total.toFixed(2)}`;
                
                // Update cart count in header
                if (document.getElementById('cart-count')) {
                    document.getElementById('cart-count').textContent = data.cart_count;
                }
                
                // Update order summary WITHOUT page reload
                updateOrderSummary(data.cart_total);
            } else {
                alert(data.message || 'Failed to update quantity');
            }
        }
    } catch (error) {
        console.error('Error:', error);
        // Try alternative route if first fails
        tryAlternativeUpdate(itemId, change);
    }
}

async function tryAlternativeUpdate(itemId, change) {
    try {
        const quantityInput = document.getElementById(`quantity-${itemId}`);
        let currentQuantity = parseInt(quantityInput.value);
        const newQuantity = currentQuantity + change;
        
        if (newQuantity >= 1) {
            // Try form submission as fallback
            const formData = new FormData();
            formData.append('_token', '{{ csrf_token() }}');
            formData.append('quantity', newQuantity);
            formData.append('_method', 'PUT');
            
            const response = await fetch(`/cart/${itemId}`, {
                method: 'POST',
                body: formData
            });
            
            if (response.ok) {
                // Reload page as fallback
                location.reload();
            } else {
                alert('Unable to update quantity. Please refresh the page.');
            }
        }
    } catch (error) {
        console.error('Fallback error:', error);
        alert('An error occurred. Please refresh the page and try again.');
    }
}

async function removeFromCart(itemId) {
    if (confirm('Are you sure you want to remove this item?')) {
        try {
            const response = await fetch(`/cart/remove/${itemId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    _method: 'DELETE' // Laravel method spoofing
                })
            });
            
            const data = await response.json();
            
            if (data.success) {
                // Remove item from table
                document.getElementById(`cart-item-${itemId}`).remove();
                
                // Update cart count in header
                if (document.getElementById('cart-count')) {
                    document.getElementById('cart-count').textContent = data.cart_count;
                }
                
                // If cart is now empty, reload the page
                if (data.cart_count === 0) {
                    location.reload();
                } else {
                    // Update order summary
                    updateOrderSummary(data.cart_total);
                }
            } else {
                alert(data.message || 'Failed to remove item');
            }
        } catch (error) {
            console.error('Error:', error);
            // Try alternative removal method
            tryAlternativeRemove(itemId);
        }
    }
}

async function tryAlternativeRemove(itemId) {
    try {
        // Try form submission as fallback
        const formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('_method', 'DELETE');
        
        const response = await fetch(`/cart/${itemId}`, {
            method: 'POST',
            body: formData
        });
        
        if (response.ok) {
            // Reload page as fallback
            location.reload();
        } else {
            alert('Unable to remove item. Please refresh the page.');
        }
    } catch (error) {
        console.error('Fallback error:', error);
        alert('An error occurred. Please refresh the page and try again.');
    }
}

function updateOrderSummary(cartTotal) {
    // Calculate new totals based on cart total
    const subtotal = cartTotal;
    const tax = subtotal * 0.10; // 10% tax
    const shipping = 15.00; // Fixed shipping
    const total = subtotal + tax + shipping;
    
    // Update the order summary display
    document.getElementById('cart-subtotal').textContent = `$${subtotal.toFixed(2)}`;
    document.getElementById('cart-tax').textContent = `$${tax.toFixed(2)}`;
    document.getElementById('cart-total').textContent = `$${total.toFixed(2)}`;
}

// Also need to update the products page quantity selector to allow unlimited
document.addEventListener('DOMContentLoaded', function() {
    // Remove max="5" limit from product page quantity selectors
    document.querySelectorAll('.quantity-selector').forEach(select => {
        select.removeAttribute('max');
    });
});
</script>
@endsection