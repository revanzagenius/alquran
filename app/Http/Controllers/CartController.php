<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1',
        ]);

        $user = Auth::user();
        $productId = $request->product_id;
        $quantity = $request->quantity ?? 1;

        // Cek jika produk sudah ada di keranjang user, update quantity
        $cart = Cart::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->first();

        if ($cart) {
            $cart->quantity += $quantity;
            $cart->save();
        } else {
            Cart::create([
                'user_id' => $user->id,
                'product_id' => $productId,
                'quantity' => $quantity,
            ]);
        }

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    public function index()
    {
        $carts = \App\Models\Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();
        return view('keranjang', compact('carts'));
    }

    public function update(Request $request, $id)
    {
        $cart = \App\Models\Cart::where('user_id', auth()->id())->findOrFail($id);
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);
        $cart->quantity = $request->quantity;
        $cart->save();
        return redirect()->back()->with('success', 'Jumlah produk berhasil diubah!');
    }

    public function destroy($id)
    {
        $cart = \App\Models\Cart::where('user_id', auth()->id())->findOrFail($id);
        $cart->delete();
        return redirect()->back()->with('success', 'Produk dihapus dari keranjang!');
    }
}
