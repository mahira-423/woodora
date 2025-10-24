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
                                <input type="text" name="search" class="form-control" placeholder="Search products..." value="{{ $search ?? '' }}">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <select name="category" class="form-select" onchange="this.form.submit()">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}" {{ ($category ?? 'All Categories') == $cat ? 'selected' : '' }}>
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
                        <img src="{{ $product['image'] }}" class="card-img-top product-image" alt="{{ $product['name'] }}">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title">{{ $product['name'] }}</h5>
                                <span class="badge bg-primary">{{ $product['category'] }}</span>
                            </div>
                            <p class="card-text flex-grow-1">{{ $product['description'] }}</p>
                            
                            <!-- Features -->
                            <div class="mb-3">
                                @foreach($product['features'] as $feature)
                                <span class="badge bg-light text-dark me-1 mb-1">
                                    <i class="fas fa-check-circle text-success me-1"></i>{{ $feature }}
                                </span>
                                @endforeach
                            </div>
                            
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <p class="price mb-0">${{ number_format($product['price'], 2) }}</p>
                                    <div class="rating">
                                        <i class="fas fa-star text-warning"></i>
                                        <i class="fas fa-star text-warning"></i>
                                        <i class="fas fa-star text-warning"></i>
                                        <i class="fas fa-star text-warning"></i>
                                        <i class="fas fa-star-half-alt text-warning"></i>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <select class="form-select quantity-selector">
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                    </select>
                                    <button class="btn btn-primary add-to-cart ms-2" 
                                            data-product="{{ $product['name'] }}" 
                                            data-price="{{ $product['price'] }}">
                                        <i class="fas fa-cart-plus"></i> Add to Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-search fa-3x text-muted mb-3"></i>
                <h4 class="text-muted">No products found</h4>
                <p class="text-muted">Try adjusting your search or filter criteria</p>
                <a href="{{ route('products') }}" class="btn btn-primary">View All Products</a>
            </div>
            @endif

            <!-- Category Sections -->
            @if(!$search && $category == 'All Categories')
            <div class="mt-5">
                <!-- Dining Room Section -->
                <div class="category-section mb-5">
                    <h3 class="section-title">Dining Room</h3>
                    <div class="row">
                        @foreach($filteredProducts->where('category', 'Dining Room')->take(3) as $product)
                        <div class="col-md-4 mb-4">
                            <div class="card product-card h-100">
                                <img src="{{ $product['image'] }}" class="card-img-top product-image" alt="{{ $product['name'] }}">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title">{{ $product['name'] }}</h5>
                                    <p class="card-text flex-grow-1">{{ Str::limit($product['description'], 100) }}</p>
                                    <p class="price">${{ number_format($product['price'], 2) }}</p>
                                    <button class="btn btn-primary add-to-cart mt-auto" 
                                            data-product="{{ $product['name'] }}" 
                                            data-price="{{ $product['price'] }}">
                                        <i class="fas fa-cart-plus"></i> Add to Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Living Room Section -->
                <div class="category-section mb-5">
                    <h3 class="section-title">Living Room</h3>
                    <div class="row">
                        @foreach($filteredProducts->where('category', 'Living Room')->take(3) as $product)
                        <div class="col-md-4 mb-4">
                            <div class="card product-card h-100">
                                <img src="{{ $product['image'] }}" class="card-img-top product-image" alt="{{ $product['name'] }}">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title">{{ $product['name'] }}</h5>
                                    <p class="card-text flex-grow-1">{{ Str::limit($product['description'], 100) }}</p>
                                    <p class="price">${{ number_format($product['price'], 2) }}</p>
                                    <button class="btn btn-primary add-to-cart mt-auto" 
                                            data-product="{{ $product['name'] }}" 
                                            data-price="{{ $product['price'] }}">
                                        <i class="fas fa-cart-plus"></i> Add to Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Bedroom Section -->
                <div class="category-section mb-5">
                    <h3 class="section-title">Bedroom</h3>
                    <div class="row">
                        @foreach($filteredProducts->where('category', 'Bedroom')->take(3) as $product)
                        <div class="col-md-4 mb-4">
                            <div class="card product-card h-100">
                                <img src="{{ $product['image'] }}" class="card-img-top product-image" alt="{{ $product['name'] }}">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title">{{ $product['name'] }}</h5>
                                    <p class="card-text flex-grow-1">{{ Str::limit($product['description'], 100) }}</p>
                                    <p class="price">${{ number_format($product['price'], 2) }}</p>
                                    <button class="btn btn-primary add-to-cart mt-auto" 
                                            data-product="{{ $product['name'] }}" 
                                            data-price="{{ $product['price'] }}">
                                        <i class="fas fa-cart-plus"></i> Add to Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Office Section -->
                <div class="category-section">
                    <h3 class="section-title">Office</h3>
                    <div class="row">
                        @foreach($filteredProducts->where('category', 'Office')->take(3) as $product)
                        <div class="col-md-4 mb-4">
                            <div class="card product-card h-100">
                                <img src="{{ $product['image'] }}" class="card-img-top product-image" alt="{{ $product['name'] }}">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title">{{ $product['name'] }}</h5>
                                    <p class="card-text flex-grow-1">{{ Str::limit($product['description'], 100) }}</p>
                                    <p class="price">${{ number_format($product['price'], 2) }}</p>
                                    <button class="btn btn-primary add-to-cart mt-auto" 
                                            data-product="{{ $product['name'] }}" 
                                            data-price="{{ $product['price'] }}">
                                        <i class="fas fa-cart-plus"></i> Add to Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>
    </section>
@endsection

@section('scripts')
<script>
    // Enhanced search functionality
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.querySelector('input[name="search"]');
        const categorySelect = document.querySelector('select[name="category"]');
        
        // Real-time search (optional - uncomment if you want instant search)
        /*
        searchInput.addEventListener('input', function() {
            if (this.value.length >= 3 || this.value.length === 0) {
                this.form.submit();
            }
        });
        */

        // Add to cart functionality
        document.querySelectorAll('.add-to-cart').forEach(button => {
            button.addEventListener('click', function() {
                const product = this.getAttribute('data-product');
                const price = parseFloat(this.getAttribute('data-price'));
                const quantity = this.parentElement.querySelector('.quantity-selector') ? 
                                parseInt(this.parentElement.querySelector('.quantity-selector').value) : 1;
                
                // Update cart count
                let cartCount = parseInt(document.getElementById('cart-count').textContent);
                cartCount += quantity;
                document.getElementById('cart-count').textContent = cartCount;
                
                // Show success message
                alert(`${quantity} ${product}(s) added to cart!`);
            });
        });
    });
</script>
@endsection