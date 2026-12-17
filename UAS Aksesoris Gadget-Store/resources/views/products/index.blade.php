@extends('layouts.app')
@section('title', 'Katalog - Toko Aksesoris Gadget')
@section('content')
<section class="hero"><h1>Upgrade Gadget Kamu!</h1><p>Temukan berbagai aksesoris gadget untuk kebutuhan sehari-hari.</p></section>
<h1 class="section-title">Katalog Aksesoris Gadget</h1>
<form action="{{ route('products.index') }}" method="GET" class="search-form">
    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, kategori, atau deskripsi produk...">
    <button class="btn" type="submit">Cari</button><a class="btn btn-secondary" href="{{ route('products.index') }}">Reset</a>
</form>
@if($products->count())
    <div class="product-grid">
        @foreach($products as $product)
            @php
                $knownImages = ['Charger Type C' => 'Charger Type C.jpg', 'Tempered Glass' => 'Tempered Glass.jpg', 'Wireless Earbuds' => 'Wireless Earbuds.jpg', 'Neiku' => 'Neiku.jpg', 'Corde' => 'Corde.jpg'];
                $imageUrl = $product->image
                    ? (str_starts_with($product->image, 'images/') ? asset($product->image) : \Illuminate\Support\Facades\Storage::url($product->image))
                    : (isset($knownImages[$product->name]) ? asset('images/'.$knownImages[$product->name]) : null);
            @endphp
            <article class="product-card">
                @if($imageUrl)<img src="{{ $imageUrl }}" alt="{{ $product->name }}">@else<div class="image-placeholder">Foto belum tersedia</div>@endif
                <span class="category-label">{{ $product->category ?: 'Aksesoris Gadget' }}</span>
                <h2>{{ $product->name }}</h2><p>{{ $product->description }}</p>
                <p class="price">Rp {{ number_format($product->price, 0, ',', '.') }}</p><p class="stock">Stok: {{ $product->stock }}</p>
                @if(auth()->user()->role === 'admin')
                    <div class="actions"><a class="btn" href="{{ route('products.edit', $product->id) }}">Edit</a>
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">@csrf @method('DELETE')<button class="btn btn-danger" type="submit">Hapus</button></form>
                    </div>
                @elseif($product->stock > 0)
                    <form action="{{ route('cart.store', $product->id) }}" method="POST">@csrf<button class="btn btn-block" type="submit">Tambah ke Keranjang</button></form>
                @else<p class="out-of-stock">Stok habis</p>@endif
            </article>
        @endforeach
    </div>
    <div class="pagination-wrap">{{ $products->links() }}</div>
@else<p class="empty-state">{{ $search ? 'Produk tidak ditemukan.' : 'Belum ada produk tersedia.' }}</p>@endif
@endsection
