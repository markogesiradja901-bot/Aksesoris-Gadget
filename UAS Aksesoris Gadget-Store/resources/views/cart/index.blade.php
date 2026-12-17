@extends('layouts.app')
@section('title', 'Keranjang Belanja')
@section('content')
<h1 class="section-title">Keranjang Belanja</h1>
@if($carts->count())
    <div class="table-wrap"><table><thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th>Aksi</th></tr></thead><tbody>
    @foreach($carts as $cart)
        @if($cart->product)
        <tr><td>{{ $cart->product->name }}</td><td>Rp {{ number_format($cart->product->price, 0, ',', '.') }}</td>
        <td><form class="inline-form" action="{{ route('cart.update', $cart->id) }}" method="POST">@csrf @method('PUT')<input class="quantity-input" type="number" name="quantity" min="1" max="{{ $cart->product->stock }}" value="{{ $cart->quantity }}"><button class="btn btn-small" type="submit">Ubah</button></form></td>
        <td>Rp {{ number_format($cart->product->price * $cart->quantity, 0, ',', '.') }}</td>
        <td><form action="{{ route('cart.destroy', $cart->id) }}" method="POST">@csrf @method('DELETE')<button class="btn btn-danger btn-small" type="submit">Hapus</button></form></td></tr>
        @endif
    @endforeach
    </tbody></table></div>
    <div class="cart-total"><h2>Total: Rp {{ number_format($total, 0, ',', '.') }}</h2><a class="btn" href="{{ route('checkout.index') }}">Lanjut Checkout</a></div>
@else
    <p class="empty-state">Keranjang masih kosong.</p><a class="btn" href="{{ route('products.index') }}">Belanja Sekarang</a>
@endif
@endsection
