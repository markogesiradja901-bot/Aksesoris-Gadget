@extends('layouts.app')
@section('title', 'Riwayat Transaksi')
@section('content')
<h1 class="section-title">Riwayat Transaksi</h1>
@if($orders->count())
    @foreach($orders as $order)
        <section class="order-card">
            <div class="order-heading"><div><h2>Pesanan #{{ $order->id }}</h2><p>{{ $order->created_at->format('d-m-Y H:i') }}</p></div><span class="status-pill">{{ $order->status }}</span></div>
            <p><strong>Alamat pengiriman:</strong> {{ $order->shipping_address }}</p>
            <div class="order-items">
                @foreach($order->items as $item)
                    <div class="summary-row"><span>{{ $item->product->name ?? 'Produk tidak tersedia' }} × {{ $item->quantity }}</span><strong>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</strong></div>
                @endforeach
            </div>
            <h3 class="summary-total">Total: Rp {{ number_format($order->total_price, 0, ',', '.') }}</h3>
        </section>
    @endforeach
@else
    <p class="empty-state">Belum ada transaksi. Pesanan yang selesai di-checkout akan muncul di sini.</p>
    <a class="btn" href="{{ route('products.index') }}">Mulai Belanja</a>
@endif
@endsection
