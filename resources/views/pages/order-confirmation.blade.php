@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow border-0">
                <div class="card-body text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-check-circle fa-5x text-success"></i>
                    </div>
                    <h1 class="display-5 fw-bold text-success mb-3">Order Confirmed!</h1>
                    <p class="lead mb-4">Thank you for your order. We've received it and will process it shortly.</p>
                    
                    <div class="alert alert-info mb-4">
                        <h5 class="alert-heading">Order Details</h5>
                        <p class="mb-1"><strong>Order Number:</strong> {{ $order->order_number }}</p>
                        <p class="mb-1"><strong>Order Date:</strong> {{ $order->created_at->format('F d, Y') }}</p>
                        <p class="mb-1"><strong>Total Amount:</strong> ${{ number_format($order->total, 2) }}</p>
                        <p class="mb-0"><strong>Status:</strong> <span class="badge bg-warning">{{ ucfirst($order->status) }}</span></p>
                    </div>
                    
                    <div class="mb-4">
                        <h5 class="mb-3">What's Next?</h5>
                        <div class="row text-start">
                            <div class="col-md-4 mb-3">
                                <div class="text-center">
                                    <i class="fas fa-envelope fa-2x text-primary mb-2"></i>
                                    <h6>Order Confirmation</h6>
                                    <small class="text-muted">You'll receive an email confirmation shortly.</small>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="text-center">
                                    <i class="fas fa-truck fa-2x text-primary mb-2"></i>
                                    <h6>Shipping Updates</h6>
                                    <small class="text-muted">We'll notify you when your order ships.</small>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="text-center">
                                    <i class="fas fa-box-open fa-2x text-primary mb-2"></i>
                                    <h6>Delivery</h6>
                                    <small class="text-muted">Estimated delivery: 3-5 business days.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-center">
                        <a href="{{ route('orders.index') }}" class="btn btn-primary btn-lg px-4 me-md-2">
                            <i class="fas fa-list me-2"></i>View My Orders
                        </a>
                        <a href="{{ route('products') }}" class="btn btn-outline-primary btn-lg px-4">
                            <i class="fas fa-shopping-bag me-2"></i>Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection