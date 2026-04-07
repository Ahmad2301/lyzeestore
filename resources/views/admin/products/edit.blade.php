@extends('layouts.admin')

@section('title', 'Edit Produk')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Produk</h3>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="name">Nama Produk</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="sku">SKU</label>
                            <input type="text" name="sku" class="form-control" value="{{ old('sku', $product->sku) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="price">Harga</label>
                            <input type="number" name="price" class="form-control" step="0.01" value="{{ old('price', $product->price) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="stock">Stok</label>
                            <input type="number" name="stock" class="form-control" value="{{ old('stock', $product->stock) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="type">Tipe</label>
                            <input type="text" name="type" class="form-control" value="{{ old('type', $product->type) }}">
                        </div>

                        <div class="form-group">
                            <label for="photo">Foto Produk</label>
                            <input type="file" name="photo" class="form-control-file" accept="image/*">
                            @if (isset($product->meta['photo']))
                                <small class="form-text text-muted">Biarkan kosong jika tidak ingin mengubah foto.</small>
                                <img src="{{ Storage::url($product->meta['photo']) }}" alt="{{ $product->name }}" class="img-thumbnail mt-2" style="max-height: 100px;">
                            @endif
                        </div>

                        <div class="form-group">
                            <label for="description">Deskripsi</label>
                            <textarea name="description" class="form-control" rows="3">{{ old('description', $product->meta['description'] ?? '') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="promo_price">Harga Promo</label>
                            <input type="number" name="promo_price" class="form-control" step="0.01" value="{{ old('promo_price', $product->meta['promo_price'] ?? '') }}">
                        </div>

                        <div class="form-group">
                            <label for="category">Kategori</label>
                            <input type="text" name="category" class="form-control" value="{{ old('category', $product->meta['category'] ?? '') }}">
                        </div>

                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
