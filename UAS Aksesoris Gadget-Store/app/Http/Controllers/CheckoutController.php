<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CheckoutController extends Controller
{
    public function index()
    {
        $carts = Cart::with('product')->where('user_id', auth()->id())->get();

        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        $total = $carts->sum(fn ($cart) => $cart->product ? $cart->product->price * $cart->quantity : 0);

        return view('checkout.index', compact('carts', 'total'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'shipping_address' => ['required', 'string', 'min:5', 'max:2000'],
        ]);

        try {
            $order = DB::transaction(function () use ($validated) {
                $carts = Cart::with('product')
                    ->where('user_id', auth()->id())
                    ->lockForUpdate()
                    ->get();

                if ($carts->isEmpty()) {
                    throw new RuntimeException('Keranjang masih kosong.');
                }

                $total = 0;
                foreach ($carts as $cart) {
                    $product = $cart->product;
                    if (!$product || $product->stock < $cart->quantity) {
                        throw new RuntimeException('Stok produk tidak mencukupi: '.($product->name ?? 'Produk tidak ditemukan'));
                    }
                    $total += $product->price * $cart->quantity;
                }

                $order = Order::create([
                    'user_id' => auth()->id(),
                    'total_price' => $total,
                    'status' => 'Menunggu',
                    'shipping_address' => $validated['shipping_address'],
                ]);

                foreach ($carts as $cart) {
                    $product = $cart->product;
                    $order->items()->create([
                        'product_id' => $product->id,
                        'quantity' => $cart->quantity,
                        'price' => $product->price,
                    ]);
                    $product->decrement('stock', $cart->quantity);
                    $cart->delete();
                }

                return $order;
            });

            return redirect()->route('orders.index')->with('success', 'Checkout berhasil. Pesanan #'.$order->id.' sudah dibuat.');
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
