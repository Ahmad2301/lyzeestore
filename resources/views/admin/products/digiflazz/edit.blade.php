@extends('layouts.admin')

@section('title', 'Edit Produk Digiflazz')

@section('content')
<div class="container-fluid">
    <h1>Edit Produk Digiflazz</h1>
    <form action="{{ route('admin.products.digiflazz.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name" class="form-label">Nama Produk</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $product->name) }}" required>
            @error('name')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="sku" class="form-label">SKU</label>
            <input type="text" class="form-control" id="sku" name="sku" value="{{ old('sku', $product->sku) }}" required>
            @error('sku')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="price" class="form-label">Harga</label>
            <input type="number" class="form-control" id="price" name="price" value="{{ old('price', $product->price) }}" required>
            @error('price')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="stock" class="form-label">Stok</label>
            <input type="number" class="form-control" id="stock" name="stock" value="{{ old('stock', $product->stock) }}" required>
            @error('stock')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="photo" class="form-label">Foto Produk</label>
            <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
            @if($product->meta['photo'] ?? false)
                <img src="{{ Storage::url($product->meta['photo']) }}" alt="Foto Produk" class="mt-2" style="max-width: 200px;">
            @endif
            @error('photo')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi</label>
            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $product->meta['description'] ?? '') }}</textarea>
            @error('description')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="promo_price" class="form-label">Harga Promo</label>
            <input type="number" class="form-control" id="promo_price" name="promo_price" value="{{ old('promo_price', $product->meta['promo_price'] ?? '') }}">
            @error('promo_price')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="category" class="form-label">Kategori</label>
            <input type="text" class="form-control" id="category" name="category" value="{{ old('category', $product->meta['category'] ?? '') }}">
            @error('category')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.products.digiflazz') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
