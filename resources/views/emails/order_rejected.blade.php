@component('mail::message')
# Pesanan Ditolak ❌

Halo {{ $order->customer->name }},

Sayangnya pesanan kamu dengan ID **{{ $order->ref_id }}** gagal diproses.

**Detail Pesanan:**
- Game: {{ $order->game }}
- Jumlah: {{ $order->quantity }}
- Harga: Rp {{ number_format($order->amount, 0, ',', '.') }}

Kalau sudah bayar, jangan khawatir, tim kami akan segera bantu refund.
Hubungi CS kalau butuh bantuan lebih lanjut.

Salam hangat,  
**LyzeeStore Team**  
noreply@lyzeestore.online
@endcomponent
