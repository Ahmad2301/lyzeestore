@extends('layouts.admin')

@section('title', 'Edit Status Pesanan')
@section('breadcrumb', 'Edit Pesanan')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Status Pesanan: {{ $order->ref_id }}</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.orders.update', $order) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Status utama -->
                        <div class="form-group">
                            <label for="status">Status Pesanan</label>
                            <select name="status" class="form-control" required>
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                <option value="success" {{ $order->status == 'success' ? 'selected' : '' }}>Success</option>
                                <option value="failed" {{ $order->status == 'failed' ? 'selected' : '' }}>Failed</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>

                        <!-- Manual status, cuma muncul kalau order_type = manual -->
                        @if($order->order_type === 'manual')
                        <div class="form-group mt-3">
                            <label for="manual_status">Status Manual</label>
                            <select name="manual_status" class="form-control">
                                <option value="" {{ !$order->manual_status ? 'selected' : '' }}>-- Pilih --</option>
                                <option value="waiting" {{ $order->manual_status == 'waiting' ? 'selected' : '' }}>Waiting</option>
                                <option value="approved" {{ $order->manual_status == 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="rejected" {{ $order->manual_status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </div>
                        @endif

                        <button type="submit" class="btn btn-primary mt-3">Update Status</button>
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-secondary mt-3">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
