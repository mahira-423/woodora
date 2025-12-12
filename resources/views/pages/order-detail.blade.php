@extends('layouts.app')

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('orders.index') }}">My Orders</a></li>
            <li class="breadcrumb-item active">Order {{ $order->order_number }}</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="card-title mb-0">Order Details</h4>
                        <span class="badge bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'pending' ? 'warning' : 'secondary') }} fs-6">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($order->items && $order->items->count() > 0)
                                @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($item->product && $item->product->image)
                                            <img src="{{ $item->product->image }}" class="img-thumbnail me-3" style="width: 60px; height: 60px; object-fit: cover;" alt="{{ $item->product_name }}">
                                            @else
                                            <div class="img-thumbnail me-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                                <i class="fas fa-box text-muted"></i>
                                            </div>
                                            @endif
                                            <div>
                                                <h6 class="mb-1">{{ $item->product_name }}</h6>
                                                <small class="text-muted">Product ID: {{ $item->product_id }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>${{ number_format($item->price, 2) }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>${{ number_format($item->total, 2) }}</td>
                                </tr>
                                @endforeach
                                @else
                                <tr>
                                    <td colspan="4" class="text-center py-3">
                                        <i class="fas fa-exclamation-circle text-muted me-2"></i>
                                        No items found for this order
                                    </td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Shipping Information -->
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-4">Shipping Information</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Shipping Address</h6>
                            <p class="mb-1">
                                {{ $order->shipping_address['first_name'] ?? '' }} {{ $order->shipping_address['last_name'] ?? '' }}<br>
                                {{ $order->shipping_address['address'] ?? '' }}<br>
                                {{ $order->shipping_address['city'] ?? '' }}, {{ $order->shipping_address['state'] ?? '' }} {{ $order->shipping_address['zip'] ?? '' }}<br>
                                {{ $order->shipping_address['country'] ?? '' }}<br>
                                Phone: {{ $order->shipping_address['phone'] ?? '' }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6>Order Summary</h6>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal</span>
                                <span>${{ number_format($order->subtotal, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Tax</span>
                                <span>${{ number_format($order->tax, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Shipping</span>
                                <span>${{ number_format($order->shipping, 2) }}</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-2">
                                <strong>Total</strong>
                                <strong>${{ number_format($order->total, 2) }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">Order Information</h5>
                    <div class="mb-3">
                        <strong>Order Number:</strong><br>
                        <code>{{ $order->order_number }}</code>
                    </div>
                    <div class="mb-3">
                        <strong>Order Date:</strong><br>
                        {{ $order->created_at->format('F d, Y h:i A') }}
                    </div>
                    <div class="mb-3">
                        <strong>Payment Method:</strong><br>
                        {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}
                    </div>
                    <div class="mb-3">
                        <strong>Payment Status:</strong><br>
                        <span class="badge bg-{{ $order->payment_status == 'completed' ? 'success' : 'warning' }}">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </div>
                    @if($order->notes)
                    <div class="mb-3">
                        <strong>Order Notes:</strong><br>
                        {{ $order->notes }}
                    </div>
                    @endif
                </div>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">Need Help?</h5>
                    <p class="card-text">If you have any questions about your order, please contact our customer support.</p>
                    <a href="{{ route('contact') }}" class="btn btn-outline-primary w-100">
                        <i class="fas fa-headset me-2"></i>Contact Support
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection