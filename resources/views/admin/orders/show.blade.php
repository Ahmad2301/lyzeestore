@extends('layouts.admin')

@section('title', 'Detail Pesanan')
@section('breadcrumb', 'Detail Pesanan')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Detail Pesanan: {{ $order->ref_id }}</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-warning btn-sm">Edit Status</a>
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>ID</th>
                            <td>{{ $order->id }}</td>
                        </tr>
                        <tr>
                            <th>Ref ID</th>
                            <td>{{ $order->ref_id }}</td>
                        </tr>
                        <tr>
                            <th>Pelanggan</th>
                            <td>{{ $order->customer->name ?? 'N/A' }} ({{ $order->customer->email ?? 'N/A' }})</td>
                        </tr>
                        <tr>
                            <th>Produk SKU</th>
                            <td>{{ $order->buyer_sku_code ?? $order->product_sku ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Nomor Tujuan</th>
                            <td>{{ $order->customer_no ?? $order->destination ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>{{ ucfirst($order->status) }}</td>
                        </tr>
                        <tr>
                            <th>Status Pembayaran</th>
                            <td>{{ ucfirst($order->payment_status ?? 'N/A') }}</td>
                        </tr>
                        <tr>
                            <th>SN/Token</th>
                            <td>{{ $order->sn ?? 'Belum tersedia' }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Dibuat</th>
                            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Response Digiflazz</th>
                            <td><pre>{{ $order->digiflazz_response ? json_encode(json_decode($order->digiflazz_response), JSON_PRETTY_PRINT) : 'N/A' }}</pre></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
