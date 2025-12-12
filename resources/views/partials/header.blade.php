<nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="fas fa-chair me-2"></i>Woodora
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('products') ? 'active' : '' }}" href="{{ route('products') }}">Products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
                </li>
                @auth
                    @if(Auth::user()->email === 'admin@woodora.com')
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-shield me-1"></i> Admin
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.products.index') }}">
                                <i class="fas fa-box me-2"></i> Products
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.products.create') }}">
                                <i class="fas fa-plus-circle me-2"></i> Add New Product
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('admin.categories.index') }}">
                                <i class="fas fa-tags me-2"></i> Categories
                            </a></li>
                        </ul>
                    </li>
                    @endif
                @endauth
            </ul>
            <div class="d-flex align-items-center">
                <!-- Search form similar to your second image -->
                <form class="d-flex me-3" action="{{ route('products') }}" method="GET">
                    <input class="form-control" type="search" name="search" placeholder="Search products..." 
                           value="{{ request('search') }}">
                </form>
                
                @auth
                    <a href="{{ route('cart.index') }}" class="btn btn-outline-primary me-2 position-relative">
                        <i class="fas fa-shopping-cart"></i> Cart 
                        <span class="badge bg-primary" id="cart-count">
                            {{ auth()->check() ? auth()->user()->cartItems->sum('quantity') : 0 }}
                        </span>
                    </a>
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            {{ Auth::user()->name }}
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('orders.index') }}">My Orders</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <!-- Combined Admin button for non-logged users -->
                    <div class="dropdown">
                        <button class="btn btn-outline-primary me-2 dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-shield me-1"></i> Admin
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt me-2"></i> Login
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('register') }}">
                                <i class="fas fa-user-plus me-2"></i> Register
                            </a></li>
                        </ul>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</nav>

<script>
// Update cart count dynamically
function updateCartCount() {
    @auth
    fetch('/cart/count')
        .then(response => response.json())
        .then(data => {
            document.getElementById('cart-count').textContent = data.count || 0;
        });
    @endauth
}

// Call this when page loads
document.addEventListener('DOMContentLoaded', function() {
    updateCartCount();
});
</script>