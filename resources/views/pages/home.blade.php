@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="display-4 fw-bold">Crafting Timeless Furniture</h1>
            <p class="lead">Discover our collection of premium, handcrafted furniture for every room in your home.</p>
            <a href="{{ route('products') }}" class="btn btn-primary btn-lg mt-3">Shop Now</a>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center section-title">Featured Products</h2>
            <div class="row">
                @foreach($featuredProducts as $product)
                <div class="col-md-4">
                    <div class="card product-card">
                        <img src="{{ $product['image'] }}" class="card-img-top product-image" alt="{{ $product['name'] }}">
                        <div class="card-body">
                            <h5 class="card-title">{{ $product['name'] }}</h5>
                            <p class="card-text">{{ $product['description'] }}</p>
                            <p class="price">${{ number_format($product['price'], 2) }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <select class="form-select quantity-selector">
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                </select>
                                <button class="btn btn-primary add-to-cart" 
                                        data-product="{{ $product['name'] }}" 
                                        data-price="{{ $product['price'] }}">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="text-center mt-4">
                <a href="{{ route('products') }}" class="btn btn-outline-primary">View All Products</a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2 class="section-title">About Woodora</h2>
                    <p>At Woodora, we believe that furniture should be more than just functional - it should tell a story. Our craftsmen combine traditional techniques with modern design to create pieces that will last for generations.</p>
                    <p>Each piece in our collection is carefully designed and constructed using only the finest materials, ensuring that your investment will bring beauty and comfort to your home for years to come.</p>
                </div>
                <div class="col-md-6">
                    <img src="https://images.unsplash.com/photo-1601760561441-16420502c7e0?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80" class="img-fluid rounded" alt="Woodworking">
                </div>
            </div>
        </div>
    </section>
@endsection