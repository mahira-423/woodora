@extends('layouts.app')

@section('content')
    <section class="py-5">
        <div class="container">
            <h2 class="text-center section-title">Our Products</h2>
            
            <!-- Search and Filter Section -->
            <div class="row mb-4">
                <div class="col-md-8">
                    <form action="{{ route('products') }}" method="GET" class="row g-3">
                        <div class="col-md-6">
                            <div class="input-group">
                                <input type="text" name="search" class="form-control" placeholder="Search products..." value="{{ request('search') }}">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <select name="category" class="form-select" onchange="this.form.submit()">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}" {{ request('category', 'All Categories') == $cat ? 'selected' : '' }}>
                                        {{ $cat }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <a href="{{ route('products') }}" class="btn btn-outline-secondary w-100">Reset</a>
                        </div>
                    </form>
                </div>
                <div class="col-md-4 text-end">
                    <p class="mb-0 mt-2">Showing {{ $filteredProducts->count() }} products</p>
                </div>
            </div>

            @if($filteredProducts->count() > 0)
            <div class="row">
                @foreach($filteredProducts as $product)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card product-card h-100">
                        <a href="{{ route('product.show', $product) }}">
                            <img src="{{ $product->image }}" class="card-img-top product-image" alt="{{ $product->name }}">
                        </a>
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title">
                                    <a href="{{ route('product.show', $product) }}" class="text-decoration-none text-dark">
                                        {{ $product->name }}
                                    </a>
                                </h5>
                                <span class="badge bg-primary">{{ $product->category }}</span>
                            </div>
                            <p class="card-text flex-grow-1">{{ Str::limit($product->description, 120) }}</p>
                            
                            <!-- Features -->
                            <div class="mb-3">
                                @if(is_array($product->features) && count($product->features) > 0)
                                    @foreach($product->features as $feature)
                                    <span class="badge bg-light text-dark me-1 mb-1">
                                        <i class="fas fa-check-circle text-success me-1"></i>{{ $feature }}
                                    </span>
                                    @endforeach
                                @endif
                            </div>
                            
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <p class="price mb-0">${{ number_format($product->price, 2) }}</p>
                                    <div class="rating">
                                        <i class="fas fa-star text-warning"></i>
                                        <i class="fas fa-star text-warning"></i>
                                        <i class="fas fa-star text-warning"></i>
                                        <i class="fas fa-star text-warning"></i>
                                        <i class="fas fa-star-half-alt text-warning"></i>
                                        <span class="ms-1">(4.5)</span>
                                    </div>
                                </div>
                                
                                @if($product->stock > 0)
                                <div class="d-flex justify-content-between align-items-center">
                                    <select class="form-select quantity-selector" id="quantity-{{ $product->id }}">
                                        @for($i = 1; $i <= min(5, $product->stock); $i++)
                                        <option value="{{ $i }}">{{ $i }}</option>
                                        @endfor
                                    </select>
                                    <button class="btn btn-primary add-to-cart ms-2" 
                                            data-product-id="{{ $product->id }}"
                                            data-product-name="{{ $product->name }}">
                                        <i class="fas fa-cart-plus"></i> Add to Cart
                                    </button>
                                </div>
                                @else
                                <button class="btn btn-secondary w-100" disabled>
                                    Out of Stock
                                </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- No pagination - all products show on same page -->
            
            @else
            <div class="text-center py-5">
                <i class="fas fa-search fa-3x text-muted mb-3"></i>
                <h4 class="text-muted">No products found</h4>
                <p class="text-muted">Try adjusting your search or filter criteria</p>
                <a href="{{ route('products') }}" class="btn btn-primary">View All Products</a>
            </div>
            @endif

            <!-- Category Sections -->
            @if(!request('search') && (request('category', 'All Categories') == 'All Categories'))
            <div class="mt-5">
                <!-- Dining Room Section -->
                @php
                    $diningRoomProducts = \App\Models\Product::where('category', 'Dining Room')->take(3)->get();
                @endphp
                @if($diningRoomProducts->count() > 0)
                <div class="category-section mb-5">
                    <h3 class="section-title">Dining Room</h3>
                    <div class="row">
                        @foreach($diningRoomProducts as $product)
                        <div class="col-md-4 mb-4">
                            <div class="card product-card h-100">
                                <a href="{{ route('product.show', $product) }}">
                                    <img src="{{ $product->image }}" class="card-img-top product-image" alt="{{ $product->name }}">
                                </a>
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title">
                                        <a href="{{ route('product.show', $product) }}" class="text-decoration-none text-dark">
                                            {{ $product->name }}
                                        </a>
                                    </h5>
                                    <p class="card-text flex-grow-1">{{ Str::limit($product->description, 100) }}</p>
                                    <p class="price">${{ number_format($product->price, 2) }}</p>
                                    @if($product->stock > 0)
                                    <button class="btn btn-primary add-to-cart mt-auto" 
                                            data-product-id="{{ $product->id }}"
                                            data-product-name="{{ $product->name }}">
                                        <i class="fas fa-cart-plus"></i> Add to Cart
                                    </button>
                                    @else
                                    <button class="btn btn-secondary mt-auto" disabled>
                                        Out of Stock
                                    </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Living Room Section -->
                @php
                    $livingRoomProducts = \App\Models\Product::where('category', 'Living Room')->take(3)->get();
                @endphp
                @if($livingRoomProducts->count() > 0)
                <div class="category-section mb-5">
                    <h3 class="section-title">Living Room</h3>
                    <div class="row">
                        @foreach($livingRoomProducts as $product)
                        <div class="col-md-4 mb-4">
                            <div class="card product-card h-100">
                                <a href="{{ route('product.show', $product) }}">
                                    <img src="{{ $product->image }}" class="card-img-top product-image" alt="{{ $product->name }}">
                                </a>
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title">
                                        <a href="{{ route('product.show', $product) }}" class="text-decoration-none text-dark">
                                            {{ $product->name }}
                                        </a>
                                    </h5>
                                    <p class="card-text flex-grow-1">{{ Str::limit($product->description, 100) }}</p>
                                    <p class="price">${{ number_format($product->price, 2) }}</p>
                                    @if($product->stock > 0)
                                    <button class="btn btn-primary add-to-cart mt-auto" 
                                            data-product-id="{{ $product->id }}"
                                            data-product-name="{{ $product->name }}">
                                        <i class="fas fa-cart-plus"></i> Add to Cart
                                    </button>
                                    @else
                                    <button class="btn btn-secondary mt-auto" disabled>
                                        Out of Stock
                                    </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Bedroom Section -->
                @php
                    $bedroomProducts = \App\Models\Product::where('category', 'Bedroom')->take(3)->get();
                @endphp
                @if($bedroomProducts->count() > 0)
                <div class="category-section mb-5">
                    <h3 class="section-title">Bedroom</h3>
                    <div class="row">
                        @foreach($bedroomProducts as $product)
                        <div class="col-md-4 mb-4">
                            <div class="card product-card h-100">
                                <a href="{{ route('product.show', $product) }}">
                                    <img src="{{ $product->image }}" class="card-img-top product-image" alt="{{ $product->name }}">
                                </a>
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title">
                                        <a href="{{ route('product.show', $product) }}" class="text-decoration-none text-dark">
                                            {{ $product->name }}
                                        </a>
                                    </h5>
                                    <p class="card-text flex-grow-1">{{ Str::limit($product->description, 100) }}</p>
                                    <p class="price">${{ number_format($product->price, 2) }}</p>
                                    @if($product->stock > 0)
                                    <button class="btn btn-primary add-to-cart mt-auto" 
                                            data-product-id="{{ $product->id }}"
                                            data-product-name="{{ $product->name }}">
                                        <i class="fas fa-cart-plus"></i> Add to Cart
                                    </button>
                                    @else
                                    <button class="btn btn-secondary mt-auto" disabled>
                                        Out of Stock
                                    </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Office Section -->
                @php
                    $officeProducts = \App\Models\Product::where('category', 'Office')->take(3)->get();
                @endphp
                @if($officeProducts->count() > 0)
                <div class="category-section">
                    <h3 class="section-title">Office</h3>
                    <div class="row">
                        @foreach($officeProducts as $product)
                        <div class="col-md-4 mb-4">
                            <div class="card product-card h-100">
                                <a href="{{ route('product.show', $product) }}">
                                    <img src="{{ $product->image }}" class="card-img-top product-image" alt="{{ $product->name }}">
                                </a>
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title">
                                        <a href="{{ route('product.show', $product) }}" class="text-decoration-none text-dark">
                                            {{ $product->name }}
                                        </a>
                                    </h5>
                                    <p class="card-text flex-grow-1">{{ Str::limit($product->description, 100) }}</p>
                                    <p class="price">${{ number_format($product->price, 2) }}</p>
                                    @if($product->stock > 0)
                                    <button class="btn btn-primary add-to-cart mt-auto" 
                                            data-product-id="{{ $product->id }}"
                                            data-product-name="{{ $product->name }}">
                                        <i class="fas fa-cart-plus"></i> Add to Cart
                                    </button>
                                    @else
                                    <button class="btn btn-secondary mt-auto" disabled>
                                        Out of Stock
                                    </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            @endif
        </div>
    </section>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add to cart functionality
        document.querySelectorAll('.add-to-cart').forEach(button => {
            button.addEventListener('click', function() {
                const productId = this.getAttribute('data-product-id');
                const productName = this.getAttribute('data-product-name');
                const quantity = this.closest('.card-body').querySelector('.quantity-selector') ? 
                                this.closest('.card-body').querySelector('.quantity-selector').value : 1;
                
                // For category sections that don't have quantity selectors
                const quantityInput = document.getElementById(`quantity-${productId}`);
                const finalQuantity = quantityInput ? quantityInput.value : quantity;
                
                fetch(`/cart/add/${productId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        quantity: finalQuantity
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(`${finalQuantity} ${productName}(s) added to cart!`);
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
            });
        });
    });
</script>
@endsection