<footer class="py-4 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h5><i class="fas fa-chair me-2"></i>Woodora</h5>
                <p>Crafting timeless furniture for your home.</p>
            </div>
            <div class="col-md-4">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ route('home') }}" class="text-light">Home</a></li>
                    <li><a href="{{ route('products') }}" class="text-light">Products</a></li>
                    <li><a href="{{ route('contact') }}" class="text-light">Contact</a></li>
                    @auth
                    <li><a href="{{ route('orders.index') }}" class="text-light">My Orders</a></li>
                    @endauth
                </ul>
            </div>
            <div class="col-md-4">
                <h5>Connect With Us</h5>
                <div>
                    <a href="#" class="text-light me-3"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="text-light me-3"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-light me-3"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-light"><i class="fab fa-pinterest"></i></a>
                </div>
                <div class="mt-3">
                    <p class="mb-1"><i class="fas fa-envelope me-2"></i>info@woodora.com</p>
                    <p class="mb-0"><i class="fas fa-phone me-2"></i>(123) 456-7890</p>
                </div>
            </div>
        </div>
        <hr class="my-4">
        <div class="text-center">
            <p>&copy; 2023 Woodora. All rights reserved.</p>
        </div>
    </div>
</footer>