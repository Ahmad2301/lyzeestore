@extends('layouts.admin')

@section('title', 'Detail Pelanggan')
@section('breadcrumb', 'Detail Pelanggan')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Detail Pelanggan: {{ $customer->name }}</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-warning btn-sm">Edit</a>
                        <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>ID</th>
                            <td>{{ $customer->id }}</td>
                        </tr>
                        <tr>
                            <th>Nama</th>
                            <td>{{ $customer->name }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $customer->email }}</td>
                        </tr>
                        <tr>
                            <th>Telepon</th>
                            <td>{{ $customer->phone ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Total Pesanan</th>
                            <td>{{ $customer->orders_count ?? 0 }}</td>
                        </tr>
                        <tr>
                            <th>Total Belanja</th>
                            <td>${{ $customer->total_spent ?? 0 }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Bergabung</th>
                            <td>{{ $customer->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
