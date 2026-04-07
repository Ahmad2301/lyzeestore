@extends('layouts.admin')

@section('title', 'Analytics Produk')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Analytics Produk</h3>
                </div>
                <div class="card-body">
                    <h4>Kategori</h4>
                    <ul>
                        @foreach($categoryCounts as $cat)
                        <li>{{ $cat->category }}: {{ $cat->count }}</li>
                        @endforeach
                    </ul>

                    <h4>Produk Terlaris</h4>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Jumlah Pesanan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topProducts as $product)
                            <tr>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->orders_count }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
