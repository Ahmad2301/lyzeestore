@extends('layouts.customer')

@section('title', 'Konfirmasi Pembayaran')

@section('content')
<div class="container py-5">
    <div class="card shadow-lg">
        <div class="card-header text-center" style="background-color: rgb(249 115 22); color: white;">
            <h4>Konfirmasi Pembayaran</h4>
        </div>
        <div class="card-body text-center">
            @if($tripayDetail && isset($tripayDetail['success']) && $tripayDetail['success'])
                @php
                    $data = $tripayDetail['data'];
                @endphp

                <!-- Invoice ID -->
                <h5 style="color: white;">ID Transaksi: <strong>{{ $data['reference'] ?? $order->ref_id }}</strong></h5>

                <!-- Payment Method -->
                <p style="color: white;">Metode Pembayaran: <strong>{{ $data['payment_method'] ?? strtoupper($order->payment_method) }}</strong></p>

                <!-- Amount -->
                <p style="color: white;">Jumlah yang harus dibayar: <strong>Rp {{ number_format($data['amount'] ?? $order->total, 0, ',', '.') }}</strong></p>

                <!-- Status -->
                <h5 style="color: white;">Status: <span class="badge bg-{{ $data['status'] === 'PAID' ? 'success' : ($data['status'] === 'EXPIRED' ? 'danger' : 'warning') }} text-dark">{{ strtoupper($data['status'] ?? $order->status) }}</span></h5>

                <!-- QR Code or VA Number -->
                @if(isset($data['qr_url']) && $data['qr_url'])
                    <div class="mt-4">
                        <h6 style="color: white;">Scan QR Code di bawah ini:</h6>
                        <img src="{{ $data['qr_url'] }}" alt="QRIS" style="max-width:300px; margin:20px 0; border: 2px solid #ddd; border-radius: 10px;">
                    </div>
                @elseif(isset($data['pay_code']) && $data['pay_code'])
                    <div class="mt-4">
                        <h6 style="color: white;">Nomor Virtual Account:</h6>
                        <div class="alert alert-info">
                            <h4 class="mb-0">{{ $data['pay_code'] }}</h4>
                        </div>
                        <p style="color: white;">Gunakan nomor VA di atas untuk melakukan pembayaran melalui bank yang sesuai.</p>
                    </div>
                @else
                    <div class="mt-4">
                        <p style="color: white;">Silakan klik tombol di bawah untuk membuka halaman pembayaran.</p>
                        <a href="{{ $data['checkout_url'] ?? $order->payment_url }}" target="_blank" class="btn btn-warning btn-lg">Bayar Sekarang</a>
                    </div>
                @endif

                <!-- Countdown Timer -->
                @if(isset($data['expired_time']) && $data['expired_time'])
                    <div class="mt-4">
                        <h6 style="color: white;">Waktu Pembayaran Berakhir:</h6>
                        <div id="countdown" class="h4 text-danger" data-expiry="{{ $data['expired_time'] }}"></div>
                    </div>
                @endif

            @else
                <!-- Fallback if API fails -->
                <h5 style="color: white;">ID Transaksi: <strong>{{ $order->ref_id }}</strong></h5>
                <p style="color: white;">Metode Pembayaran: <strong>{{ strtoupper($order->payment_method) }}</strong></p>
                <p style="color: white;">Jumlah yang harus dibayar: <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></p>
                <h5 style="color: white;">Status: <span class="badge bg-info text-dark">{{ strtoupper($order->status) }}</span></h5>

                <div class="mt-4">
                    <a href="{{ $order->payment_url }}" target="_blank" class="btn btn-warning btn-lg">Bayar Sekarang</a>
                </div>
            @endif

            <div class="mt-4">
                <a href="{{ route('customer.dashboard') }}" class="btn btn-outline-secondary">Kembali ke Beranda</a>
                <button onclick="checkPaymentStatus()" class="btn btn-outline-info">Cek Status Pembayaran</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function checkPaymentStatus() {
    fetch('{{ route("customer.payment.status", $order->id) }}')
        .then(response => response.json())
        .then(data => {
            if (data.status === 'paid') {
                alert('Pembayaran berhasil! Pesanan Anda sedang diproses.');
                window.location.href = '{{ route("customer.history") }}';
            } else if (data.status === 'expired') {
                alert('Pembayaran telah kedaluwarsa. Silakan buat pesanan baru.');
                window.location.href = '{{ route("customer.products.index") }}';
            } else {
                alert('Status pembayaran: ' + data.status);
            }
        })
        .catch(error => {
            console.error('Error checking payment status:', error);
            alert('Gagal memeriksa status pembayaran. Silakan coba lagi.');
        });
}

// Countdown Timer
@if(isset($data['expired_time']) && $data['expired_time'])
document.addEventListener('DOMContentLoaded', function() {
    const countdownElement = document.getElementById('countdown');
    const expiryTime = {{ $data['expired_time'] }} * 1000; // Convert to milliseconds

    function updateCountdown() {
        const now = new Date().getTime();
        const distance = expiryTime - now;

        if (distance > 0) {
            const hours = Math.floor(distance / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            countdownElement.innerHTML = hours + "j " + minutes + "m " + seconds + "d";
        } else {
            countdownElement.innerHTML = "WAKTU HABIS";
            countdownElement.classList.add('text-danger');
        }
    }

    updateCountdown();
    setInterval(updateCountdown, 1000);
});
@endif
</script>
@endpush
@endsection
