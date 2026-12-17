<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $carts = Cart::with('product')->where('user_id', auth()->id())->get();
        $total = $carts->sum(fn ($cart) => $cart->product ? $cart->product->price * $cart->quantity : 0);

        return view('cart.index', compact('carts', 'total'));
    }

    public function store(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        if ($product->stock < 1) {
            return back()->with('error', 'Stok produk habis.');
        }

        $cart = Cart::where('user_id', auth()->id())->where('product_id', $product->id)->first();
        if ($cart) {
            if ($cart->quantity >= $product->stock) {
                return back()->with('error', 'Jumlah melebihi stok tersedia.');
            }
            $cart->increment('quantity');
        } else {
            Cart::create(['user_id' => auth()->id(), 'product_id' => $product->id, 'quantity' => 1]);
        }

        return redirect()->route('cart.index')->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate(['quantity' => ['required', 'integer', 'min:1']]);
        $cart = Cart::where('user_id', auth()->id())->findOrFail($id);

        if (!$cart->product || $validated['quantity'] > $cart->product->stock) {
            return back()->with('error', 'Jumlah melebihi stok tersedia.');
        }

        $cart->update(['quantity' => $validated['quantity']]);
        return redirect()->route('cart.index')->with('success', 'Jumlah produk diperbarui.');
    }

    public function destroy($id)
    {
        Cart::where('user_id', auth()->id())->findOrFail($id)->delete();
        return redirect()->route('cart.index')->with('success', 'Produk dihapus dari keranjang.');
    }
}
