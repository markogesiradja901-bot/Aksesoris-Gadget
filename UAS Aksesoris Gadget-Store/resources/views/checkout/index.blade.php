@extends('layouts.app')
@section('title', 'Checkout Pesanan')
@section('content')
<h1 class="section-title">Checkout Pesanan</h1>
<div class="form-card">
    <h2>Ringkasan Belanja</h2>
    @foreach($carts as $cart)
        @if($cart->product)<div class="summary-row"><span>{{ $cart->product->name }} × {{ $cart->quantity }}</span><strong>Rp {{ number_format($cart->product->price * $cart->quantity, 0, ',', '.') }}</strong></div>@endif
    @endforeach
    <div class="summary-total">Total: Rp {{ number_format($total, 0, ',', '.') }}</div>
    <form action="{{ route('checkout.store') }}" method="POST">@csrf
        <label>Alamat Pengiriman</label><textarea name="shipping_address" rows="4" required placeholder="Masukkan alamat lengkap pengiriman...">{{ old('shipping_address') }}</textarea>
        <button class="btn btn-block" type="submit">Buat Pesanan Sekarang</button>
    </form>
</div>
@endsection
