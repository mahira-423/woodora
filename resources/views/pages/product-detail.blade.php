@extends('layouts.app')

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products') }}">Products</a></li>
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-lg-6">
            <div class="product-image-container mb-4">
                <img src="{{ $product->image }}" class="img-fluid rounded shadow" id="mainImage" alt="{{ $product->name }}">
            </div>
            @if(is_array($product->features) && count($product->features) > 0)
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Key Features:</h5>
                    <ul class="list-group list-group-flush">
                        @foreach($product->features as $feature)
                        <li class="list-group-item">
                            <i class="fas fa-check text-success me-2"></i>{{ $feature }}
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif
        </div>
        
        <div class="col-lg-6">
            <div class="product-details">
                <h1 class="h2 mb-3">{{ $product->name }}</h1>
                <div class="rating mb-3">
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star-half-alt text-warning"></i>
                    <span class="ms-2">(4.5/5.0) 128 Reviews</span>
                </div>
                
                <p class="text-muted mb-4">Category: <span class="badge bg-primary">{{ $product->category }}</span></p>
                
                <h2 class="price mb-4">${{ number_format($product->price, 2) }}</h2>
                
                <div class="stock mb-4">
                    @if($product->stock > 10)
                    <span class="badge bg-success">In Stock ({{ $product->stock }} available)</span>
                    @elseif($product->stock > 0)
                    <span class="badge bg-warning">Only {{ $product->stock }} left</span>
                    @else
                    <span class="badge bg-danger">Out of Stock</span>
                    @endif
                </div>
                
                <div class="description mb-4">
                    <h5>Description</h5>
                    <p>{{ $product->description }}</p>
                </div>
                
                @if($product->stock > 0)
                <div class="add-to-cart-section mb-5">
                    <div class="row align-items-center">
                        <div class="col-md-4 mb-3 mb-md-0">
                            <div class="input-group">
                                <button type="button" class="btn btn-outline-secondary" onclick="decrementQuantity()">-</button>
                                <input type="number" name="quantity" id="quantity" class="form-control text-center" value="1" min="1" max="{{ $product->stock }}">
                                <button type="button" class="btn btn-outline-secondary" onclick="incrementQuantity()">+</button>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <button type="button" class="btn btn-primary btn-lg w-100" onclick="addToCart({{ $product->id }}, '{{ $product->name }}')">
                                <i class="fas fa-cart-plus me-2"></i>Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
                @else
                <div class="alert alert-warning mb-5">
                    <i class="fas fa-exclamation-triangle me-2"></i>This product is currently out of stock.
                </div>
                @endif
                
                <div class="mt-4">
                    <div class="row">
                        <div class="col-6">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-shipping-fast fa-2x text-primary me-3"></i>
                                <div>
                                    <small class="d-block">Free Shipping</small>
                                    <small class="text-muted">On orders over $500</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-undo fa-2x text-primary me-3"></i>
                                <div>
                                    <small class="d-block">30-Day Returns</small>
                                    <small class="text-muted">No questions asked</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-shield-alt fa-2x text-primary me-3"></i>
                                <div>
                                    <small class="d-block">2-Year Warranty</small>
                                    <small class="text-muted">Full coverage</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-headset fa-2x text-primary me-3"></i>
                                <div>
                                    <small class="d-block">24/7 Support</small>
                                    <small class="text-muted">Customer service</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Reviews Section -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Customer Reviews</h4>
                    <div class="review-summary mb-4">
                        <div class="row align-items-center">
                            <div class="col-md-3 text-center">
                                <h1 class="display-4">4.5</h1>
                                <div class="rating">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star-half-alt text-warning"></i>
                                </div>
                                <p class="text-muted">128 Reviews</p>
                            </div>
                            <div class="col-md-9">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="d-flex align-items-center mb-2">
                                            <span class="me-3">5 stars</span>
                                            <div class="progress flex-grow-1">
                                                <div class="progress-bar bg-warning" style="width: 70%"></div>
                                            </div>
                                            <span class="ms-3">70%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Review Form -->
                    @auth
                    <div class="review-form mb-5">
                        <h5>Write a Review</h5>
                        <form>
                            <div class="mb-3">
                                <label class="form-label">Rating</label>
                                <div class="rating-select">
                                    <i class="fas fa-star fa-2x rating-star" data-rating="1"></i>
                                    <i class="fas fa-star fa-2x rating-star" data-rating="2"></i>
                                    <i class="fas fa-star fa-2x rating-star" data-rating="3"></i>
                                    <i class="fas fa-star fa-2x rating-star" data-rating="4"></i>
                                    <i class="fas fa-star fa-2x rating-star" data-rating="5"></i>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Review Title</label>
                                <input type="text" class="form-control" placeholder="Brief summary of your experience">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Your Review</label>
                                <textarea class="form-control" rows="4" placeholder="Share your thoughts about this product"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Submit Review</button>
                        </form>
                    </div>
                    @else
                    <div class="alert alert-info">
                        Please <a href="{{ route('login') }}" class="alert-link">login</a> to write a review.
                    </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function incrementQuantity() {
        const quantityInput = document.getElementById('quantity');
        const max = parseInt(quantityInput.max);
        let current = parseInt(quantityInput.value);
        if (current < max) {
            quantityInput.value = current + 1;
        }
    }
    
    function decrementQuantity() {
        const quantityInput = document.getElementById('quantity');
        let current = parseInt(quantityInput.value);
        if (current > 1) {
            quantityInput.value = current - 1;
        }
    }
    
    function addToCart(productId, productName) {
        const quantity = document.getElementById('quantity').value;
        
        fetch(`/cart/add/${productId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                quantity: quantity
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(`${quantity} ${productName}(s) added to cart!`);
                // Update cart count
                document.getElementById('cart-count').textContent = data.cart_count;
            } else {
                alert(data.message || 'Failed to add to cart');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
        });
    }
    
    // Rating stars
    document.querySelectorAll('.rating-star').forEach(star => {
        star.addEventListener('click', function() {
            const rating = this.getAttribute('data-rating');
            document.querySelectorAll('.rating-star').forEach(s => {
                if (s.getAttribute('data-rating') <= rating) {
                    s.classList.add('text-warning');
                } else {
                    s.classList.remove('text-warning');
                    s.classList.add('text-muted');
                }
            });
        });
    });
</script>
@endsection