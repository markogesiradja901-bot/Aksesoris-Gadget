@extends('layouts.app')
@section('title', 'Edit Produk')
@section('content')
<div class="form-card"><h1 class="section-title">Edit Produk</h1>
<form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">@csrf @method('PUT')
<label>Nama Produk</label><input type="text" name="name" value="{{ old('name', $product->name) }}" required>
<label>Kategori</label><input type="text" name="category" value="{{ old('category', $product->category) }}">
<label>Deskripsi</label><textarea name="description" rows="4" required>{{ old('description', $product->description) }}</textarea>
<label>Harga (Rp)</label><input type="number" name="price" min="0" step="100" value="{{ old('price', $product->price) }}" required>
<label>Stok</label><input type="number" name="stock" min="0" value="{{ old('stock', $product->stock) }}" required>
@if($product->image)<p class="help-text">Foto saat ini: {{ $product->image }}</p>@endif
<label>Ganti Foto Produk (opsional, maksimal 2 MB)</label><input type="file" name="image" accept="image/jpeg,image/png,image/webp">
<div class="form-actions"><button class="btn" type="submit">Simpan Perubahan</button><a class="btn btn-secondary" href="{{ route('products.index') }}">Batal</a></div>
</form></div>
@endsection
