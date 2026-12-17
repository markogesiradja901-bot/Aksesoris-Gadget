@extends('layouts.app')
@section('title', 'Tambah Produk')
@section('content')
<div class="form-card"><h1 class="section-title">Tambah Produk</h1>
<form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">@csrf
<label>Nama Produk</label><input type="text" name="name" value="{{ old('name') }}" required>
<label>Kategori</label><input type="text" name="category" value="{{ old('category') }}" placeholder="Contoh: Charger">
<label>Deskripsi</label><textarea name="description" rows="4" required>{{ old('description') }}</textarea>
<label>Harga (Rp)</label><input type="number" name="price" min="0" step="100" value="{{ old('price') }}" required>
<label>Stok</label><input type="number" name="stock" min="0" value="{{ old('stock', 0) }}" required>
<label>Foto Produk (JPG/PNG/WEBP, maksimal 2 MB)</label><input type="file" name="image" accept="image/jpeg,image/png,image/webp">
<div class="form-actions"><button class="btn" type="submit">Simpan Produk</button><a class="btn btn-secondary" href="{{ route('products.index') }}">Batal</a></div>
</form></div>
@endsection
