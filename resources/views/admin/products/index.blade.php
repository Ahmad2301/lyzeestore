@extends('layouts.admin')

@section('title', 'Daftar Produk')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Produk</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.products.joki.create') }}" class="btn btn-primary btn-sm">+ Tambah Joki Game</a>
                        <a href="{{ route('admin.products.akun.create') }}" class="btn btn-info btn-sm">+ Tambah Akun Game</a>
                        <a href="{{ route('admin.products.create') }}" class="btn btn-warning btn-sm">+ Tambah Produk (Digiflazz)</a>
                        <a href="{{ route('admin.products.import') }}" class="btn btn-success btn-sm">Import dari Excel</a>
                    </div>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if ($products->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nama</th>
                                        <th>SKU</th>
                                        <th>Harga</th>
                                        <th>Stok</th>
                                        <th>Tipe</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($products as $product)
                                        <tr>
                                            <td>{{ $product->id }}</td>
                                            <td>{{ $product->name }}</td>
                                            <td>{{ $product->sku }}</td>
                                            <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                            <td>{{ $product->stock }}</td>
                                            <td>{{ $product->type }}</td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.products.show', $product) }}" class="btn btn-info btn-sm">Lihat</a>
                                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-warning btn-sm">Edit</a>
                                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" style="display: inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus produk ini?')">Hapus</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        {{ $products->links() }}
                    @else
                        <p>Tidak ada produk. <a href="{{ route('admin.products.import') }}">Import dari Excel</a> atau <a href="{{ route('admin.products.create') }}">tambah manual</a>.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
