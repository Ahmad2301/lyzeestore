@extends('layouts.admin')

@section('title', 'Kelola Pembayaran')
@section('breadcrumb', 'Pembayaran')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Pembayaran</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID Pesanan</th>
                                <th>Ref ID</th>
                                <th>Pelanggan</th>
                                <th>Status Pembayaran</th>
                                <th>Status Pesanan</th>
                                <th>Jumlah</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($payments as $payment)
                            <tr>
                                <td>{{ $payment->id }}</td>
                                <td>{{ $payment->ref_id }}</td>
                                <td>{{ $payment->customer->name ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge badge-{{ $payment->payment_status == 'paid' ? 'success' : 'warning' }}">
                                        {{ ucfirst($payment->payment_status ?? 'pending') }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-{{ $payment->status == 'success' ? 'success' : ($payment->status == 'paid' ? 'info' : 'warning') }}">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </td>
                                <td>${{ $payment->amount ?? 'N/A' }}</td>
                                <td>{{ $payment->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <a href="{{ route('admin.orders.show', $payment) }}" class="btn btn-info btn-sm">Detail</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center">Tidak ada pembayaran</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $payments->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
