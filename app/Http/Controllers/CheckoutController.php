<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        $subtotal = $cartItems->sum(function ($item) {
            return $item->quantity * $item->price;
        });
        
        $tax = $subtotal * 0.10;
        $shipping = 15.00;
        $total = $subtotal + $tax + $shipping;

        return view('pages.checkout', compact('cartItems', 'subtotal', 'tax', 'shipping', 'total'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'shipping_first_name' => 'required|string|max:255',
            'shipping_last_name' => 'required|string|max:255',
            'shipping_address' => 'required|string|max:500',
            'shipping_city' => 'required|string|max:255',
            'shipping_state' => 'required|string|max:255',
            'shipping_zip' => 'required|string|max:20',
            'shipping_country' => 'required|string|max:255',
            'shipping_phone' => 'required|string|max:20',
            'billing_same' => 'boolean',
            'payment_method' => 'required|in:cod,credit_card,paypal',
            'notes' => 'nullable|string'
        ]);

        $cartItems = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        // Calculate totals
        $subtotal = $cartItems->sum(function ($item) {
            return $item->quantity * $item->price;
        });
        
        $tax = $subtotal * 0.10;
        $shipping = 15.00;
        $total = $subtotal + $tax + $shipping;

        // Prepare addresses
        $shippingAddress = [
            'first_name' => $request->shipping_first_name,
            'last_name' => $request->shipping_last_name,
            'address' => $request->shipping_address,
            'city' => $request->shipping_city,
            'state' => $request->shipping_state,
            'zip' => $request->shipping_zip,
            'country' => $request->shipping_country,
            'phone' => $request->shipping_phone
        ];

        $billingAddress = $request->billing_same 
            ? $shippingAddress 
            : [
                'first_name' => $request->billing_first_name ?? $request->shipping_first_name,
                'last_name' => $request->billing_last_name ?? $request->shipping_last_name,
                'address' => $request->billing_address ?? $request->shipping_address,
                'city' => $request->billing_city ?? $request->shipping_city,
                'state' => $request->billing_state ?? $request->shipping_state,
                'zip' => $request->billing_zip ?? $request->shipping_zip,
                'country' => $request->billing_country ?? $request->shipping_country
            ];

        // Create order
        $order = Order::create([
            'user_id' => Auth::id(),
            'status' => 'pending',
            'subtotal' => $subtotal,
            'tax' => $tax,
            'shipping' => $shipping,
            'total' => $total,
            'notes' => $request->notes,
            'shipping_address' => $shippingAddress,
            'billing_address' => $billingAddress,
            'payment_method' => $request->payment_method,
            'payment_status' => 'pending'
        ]);

        // Create order items
        foreach ($cartItems as $cartItem) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $cartItem->product_id,
                'product_name' => $cartItem->product->name,
                'quantity' => $cartItem->quantity,
                'price' => $cartItem->price,
                'total' => $cartItem->quantity * $cartItem->price
            ]);

            // Update product stock
            $cartItem->product->decrement('stock', $cartItem->quantity);
        }

        // Clear cart
        CartItem::where('user_id', Auth::id())->delete();

        return redirect()->route('order.confirmation', $order->order_number)
            ->with('success', 'Order placed successfully!');
    }

    public function confirmation($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->where('user_id', Auth::id())
            ->with('items')
            ->firstOrFail();

        return view('pages.order-confirmation', compact('order'));
    }

    public function orders()
    {
        $orders = Order::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('pages.orders', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        return view('pages.order-detail', compact('order'));
    }
}