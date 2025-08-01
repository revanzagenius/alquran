<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $carts = Cart::where('user_id', $user->id)->with('product')->get();

        $total = $carts->sum(function($cart) {
            return $cart->quantity * $cart->product->price;
        });

        return view('checkout', compact('carts', 'total'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'postal_code' => 'required|string|max:10',
            'payment_method' => 'required|in:transfer,cod',
            'shipping_method' => 'required|in:regular,express'
        ]);

        $user = Auth::user();
        $carts = Cart::where('user_id', $user->id)->with('product')->get();

        if ($carts->isEmpty()) {
            return redirect()->back()->with('error', 'Keranjang belanja kosong!');
        }

        $total = $carts->sum(function($cart) {
            return $cart->quantity * $cart->product->price;
        });

        // Calculate shipping cost
        $shippingCost = $request->shipping_method === 'express' ? 25000 : 15000;
        $grandTotal = $total + $shippingCost;

        // Create order (you can create an Order model later)
        $orderData = [
            'user_id' => $user->id,
            'order_number' => 'ORD-' . date('Ymd') . '-' . strtoupper(uniqid()),
            'total_amount' => $grandTotal,
            'shipping_cost' => $shippingCost,
            'payment_method' => $request->payment_method,
            'shipping_method' => $request->shipping_method,
            'customer_name' => $request->name,
            'customer_email' => $request->email,
            'customer_phone' => $request->phone,
            'shipping_address' => $request->address,
            'shipping_city' => $request->city,
            'shipping_postal_code' => $request->postal_code,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now()
        ];

        // For now, we'll store in session
        session(['order_data' => $orderData]);
        session(['order_items' => $carts->toArray()]);

        // Clear cart
        Cart::where('user_id', $user->id)->delete();

        return redirect()->route('checkout.success')->with('success', 'Pesanan berhasil dibuat!');
    }

    public function success()
    {
        $orderData = session('order_data');
        $orderItems = session('order_items');

        if (!$orderData) {
            return redirect('/produk');
        }

        return view('checkout-success', compact('orderData', 'orderItems'));
    }
}
