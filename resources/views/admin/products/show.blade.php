@extends('layouts.admin')

@section('title', 'Detail Produk')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Detail Produk</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
                        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-warning btn-sm">Edit</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th>Nama</th>
                                    <td>{{ $product->name }}</td>
                                </tr>
                                <tr>
                                    <th>SKU</th>
                                    <td>{{ $product->sku }}</td>
                                </tr>
                                <tr>
                                    <th>Harga</th>
                                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <th>Stok</th>
                                    <td>{{ $product->stock }}</td>
                                </tr>
                                <tr>
                                    <th>Tipe</th>
                                    <td>{{ $product->type ?? 'N/A' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            @if (isset($product->meta['photo']))
                                <img src="{{ Storage::url($product->meta['photo']) }}" alt="{{ $product->name }}" class="img-fluid" style="max-height: 300px;">
                            @else
                                <p>Tidak ada foto produk.</p>
                            @endif
                        </div>
                    </div>
                    @if (isset($product->meta['description']))
                        <hr>
                        <h5>Deskripsi</h5>
                        <p>{{ $product->meta['description'] }}</p>
                    @endif
                    @if (isset($product->meta['category']))
                        <hr>
                        <h5>Kategori</h5>
                        <p>{{ $product->meta['category'] }}</p>
                    @endif
                    @if (isset($product->meta['promo_price']))
                        <hr>
                        <h5>Harga Promo</h5>
                        <p>Rp {{ number_format($product->meta['promo_price'], 0, ',', '.') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
